# Web Blog

A blog website built with Laravel, featuring content management and database seeding for sample blog data.

## Features

- Blog post management
- Blog article listing
- Article detail page
- Database seeding using Laravel Seeder
- Fake data generation using Laravel Factory

## Tech Stack

- PHP
- Laravel
- MySQL
- HTML
- CSS
- JavaScript
- Bootstrap

## Getting Started

### 1. Clone the Repository

```bash
git clone https://github.com/arifharahapdev/web-blog.git
```

### 2. Navigate to the Project Directory

```bash
cd web-blog
```

### 3. Install Dependencies

```bash
composer install
```

### 4. Configure Environment

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

Configure your database credentials in the `.env` file.

### 5. Run Database Migrations and Seeders

```bash
php artisan migrate --seed
```

This command creates the database tables and populates them with sample data using Laravel Seeders and Factories.

### 6. Run the Application

```bash
php artisan serve
```

Open the application at:

`http://127.0.0.1:8000`

## Database

This project uses Laravel's Eloquent ORM, Database Migrations, Seeders, and Factories to manage and generate sample data.

## Author

**Arif Rahman Harahap**

- GitHub: [@arifharahapdev](https://github.com/arifharahapdev)

## License

This project is intended for educational and personal portfolio purposes.