<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Carousel;
use App\Models\blog;
use App\Models\User;
use App\Models\Comment;
use Toastr;


class UserviewController extends Controller
{
    public function __construct()
    {
        $mostPopularBlogs = Blog::with('category', 'author')->orderBy('views', 'desc')->take(7)->get();
        View::share('mostPopularBlogs', $mostPopularBlogs);

        $newestBlog = Blog::with('category', 'author')->latest()->take(7)->get();
        View::share('newestBlog', $newestBlog);

        $category = Category::all();
        View::share('category', $category);
    }


    public function index(Request $request){
        $newestPost = Blog::orderBy('created_at', 'desc')->with('category','author')->paginate(25);
        $search = $request->get('search');
        $carousel = Carousel::with('blog')->get();

        return view('user.dashboard',compact('carousel','newestPost'));
    }
    public function kategori($name){
        $blog = Blog::join('categories', 'blogs.category_id', '=', 'categories.id')
                ->where('categories.name', $name)
                ->with('category','author')
                ->select('blogs.*') // You can also use ['blogs.*'] instead of select(['blogs.*'])
                ->paginate(15);


             return view('user.kategori', compact('blog', 'name'));
    }

    public function autocompleteSearch(Request $request)
    {
        if($request->get('query'))
        {
            $query = $request->get('query');
            $data = Blog::where('title', 'LIKE', "%{$query}%")->get();
            $output = '<ul class="dropdown-menu" style="display:block; width:100%; max-height:19rem; overflow:auto; scrollbar-width: thin;">';

            if ($data->isEmpty()) {
                // Return "tidak ada" message if there are no results found
                $output .= '<li class="ms-2">tidak ada</li>';
            }

            foreach ($data as $row) {
                $output .= '<li><a class="dropdown-item" href="#">'.$row->title.'</a></li>';
            }

            $output .= '</ul>';
            echo $output;
        }
    }
    
    public function search(Request $request){
        $search = $request->get('search');
        $blog = Blog::where('title', 'LIKE', '%'.$search.'%')->paginate(15);
        $category = Category::all();

        return view('user.hasil-cari',compact('blog'));
    }
    public function blog($slug)
    {
        $blog = Blog::where('slug', 'LIKE', '%' . $slug . '%')->with('category', 'author')->first();

        $comments = Comment::where('blog_id', $blog->id)
        ->with('user')
        ->get();
        
        $commentCount = $comments->count();

        return view('user.blogpost', compact('blog','comments','commentCount'));
    }
    public function tag($tag){
        $blog = Blog::where('post_tag', $tag)
             ->with('category','author')
             ->paginate(15);

        return view('user.tag', compact('blog', 'tag'));
    }
    public function commentstore(Request $request)
    {
        // Validate the incoming request data
        $request->validate([
            'blog_id' => 'required|exists:blogs,id',
            'content' => 'required|string',
            'parent_id' => 'nullable|exists:comments,id',
        ]);

        // Create the comment
        $comment = Comment::create([
            'user_id' => Auth::id(),
            'blog_id' => $request->blog_id,
            'content' => $request->content,
            'parent_id' => $request->parent_id,
        ]);

        if ($comment) {
            // Show success toast notification
            Toastr::success('Komentar telah ditambahkan!', 'Success');
        } else {
            // Show error toast notification
            Toastr::error('Komentar telah gagal dilakukan,coba lagi', 'Error');
        }

        return back();
    }
    public function commentedit(Request $request, $id)
    {
        $comment = Comment::findOrFail($id);

        $this->authorize('update', $comment);

        if ($request->user()->can('update', $comment)) {
            
            $request->validate([
                'content' => 'required|string', 
            ]);

            // Update the comment content
            $comment->content = $request->input('content');
            $comment->save();
            Toastr::success('Komentar berhasil diperbarui.', 'Success');

            return back();
        } else {
            // If the user is not authorized, return a 403 Forbidden response
            abort(403, 'Anda tidak memiliki izin untuk mengedit komentar ini.');
        }
    }
    public function commentdelete($id){
        $comment = Comment::find($id);

        // Check if the comment exists
        if (!$comment) {
            return redirect()->back()->with('error', 'Komentae tidak ditemukan');
        }

        // Delete the comment
        $comment->delete();

        return redirect()->back()->with('success', 'komentar berhasil dihapus');
    }
    public function profile($id){
        $deleted = Blog::onlyTrashed()->get();
        $user = User::with('role')->findOrFail($id);
        $blogs = Blog::where('author_id', $id)
             ->orderBy('created_at', 'desc')
             ->paginate(20);
    
        return view('user.profile', compact('user', 'blogs','deleted'));
    }

    
    public function upload(){
        return view('user.blog.upload');
    }
    public function store(Request $request) {
        $this->validate($request, [
            'title' => 'required|unique:blogs',
            'category_id' => 'required',
            'description' => 'max:500',
            'content' => 'required'
        ]);
    
        $author_id = Auth::id();
        $cover_image_path = '';
    
        if ($request->hasFile('cover_image')) {
            $newName = uniqid() . '-' . now()->timestamp . '.' . $request->file('cover_image')->getClientOriginalExtension();
            $request->file('cover_image')->storeAs('cover_image', $newName, 'public');
            $cover_image_path = 'storage/cover_image/' . $newName;
        } elseif ($request->filled('cover_image')) {
            $cover_image_path = $request->input('cover_image');
        }
    
        try {
            $blog = new Blog();
            $blog->fill($request->except('cover_image'));
            $blog->cover_image = $cover_image_path;
            $blog->author_id = $author_id;
            $blog->save();
    
            // Flash success message
            session()->flash('success', 'Blog berhasil ditambahkan!');
        } catch (\Exception $e) {
            // Flash error message
            session()->flash('error', 'Gagal menambahkan blog.');
            dd($e->getMessage());
        }
    
        return redirect()->route('profile-user', ['id' => $author_id]);
    }
    public function edit($slug) {
        $blog = Blog::with('author', 'category')->where('slug', $slug)->firstOrFail();
        
        $author = User::where('id', '!=', $blog->author_id)->select('id', 'name')->get();
        $categories = Category::where('id', '!=', $blog->category_id)->select('id', 'name')->get();
    
        return view('user.blog.edit', compact('blog', 'author', 'categories'));
    }
    public function update(Request $request, $slug) {
        $blog = Blog::where('slug', $slug)->firstOrFail();

        // Update blog with requested fields
        $blog->update([
            'title' => $request->title,
            'category_id' => $request->category_id,
            'description' => $request->description,
            'post_tag'=> $request->post_tag,
            'content' => $request->content,
            'slug' => Str::slug($request->title)
        ]);
        
        if ($request->hasFile('cover_image')) {
            // Delete the existing cover image file if it exists
            $destination = $blog->cover_image;
            if (File::exists($destination)) {
                File::delete($destination);
            }
        
            // Generate a unique name for the new cover image
            $cover_image = $blog->id . '-' . now()->timestamp . '.' . $request->file('cover_image')->getClientOriginalExtension();
        
            // Store the new cover image
            $request->file('cover_image')->storeAs('cover_image', $cover_image, 'public');
        
            // Update the cover image path in the blog model
            $blog->cover_image = 'storage/cover_image/'. $cover_image;
        } elseif ($request->filled('cover_image')) {
            // If cover_image is not empty, update the cover image path directly
            $blog->cover_image = $request->input('cover_image');
        }
        
        // Save the updated blog
        $blog->save();

        if ($blog->save()) {
            return redirect()->route('profile-user', ['id' => $blog->author_id])->with('success', 'Blog berhasil diperbarui.');
        } else {
            return redirect()->route('profile-user', ['id' => $blog->author_id])->with('error', 'Gagal memperbarui Blog. Silakan coba lagi.');
        }
    }
    public function editprofile($id){
        $user = User::findOrFail($id);
        return view('user.edit-profile',compact('user'));
    }
    public function updateprofile($id,Request $request) {

        $user = User::findOrFail($id);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'facebook' => $request->facebook,
            'instagram' => $request->instagram,
            'twitter' => $request->twitter,
            'description' => $request->description,
        ]);
        if ($request->hasFile('profile')) {

            $destination = 'storage/profile/' . $user->profile;
            if(File::exists($destination))
            {
                File::delete($destination);
            }
            $profileName = $user->id . '-' . now()->timestamp . '.' . $request->file('profile')->getClientOriginalExtension();
            $request->file('profile')->storeAs('profile', $profileName, 'public');
            $user->profile = $profileName;
        }
        if ($request->hasFile('background')) {
            $destination = 'storage/background-profile/' . $user->background;
            if(File::exists($destination))
            {
                File::delete($destination);
            }

            $backgroundName = $user->id . '-' . now()->timestamp . '.' . $request->file('background')->getClientOriginalExtension();
            $request->file('background')->storeAs('background-profile', $backgroundName, 'public');
            $user->background= $backgroundName;
        }
        $user->save();

        if ($user->save()) {
            return redirect()->route('profile-user', ['id' => $user->id])->with('success', 'user berhasil diperbarui.');
        } else {
            return redirect()->route('profile-user', ['id' => $blog->id])->with('error', 'Gagal memperbarui user. Silakan coba lagi.');
        }
    }
    public function about(){
        return view('user.tentang');
    }
    public function contact(){
        return view('user.kontak');
    }
}

