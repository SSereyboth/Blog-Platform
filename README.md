
# Laravel 12 Blog Platform

## 1. Project Description

This is a blog platform developed using Laravel 12 and MySQL.

Users can register, log in, create blog posts, upload cover images, manage comments, and search for posts.

The system has three user roles: Reader, Author, and Admin.

## 2. Technologies Used

- PHP 8.5
- Laravel 12
- MySQL
- HTML
- CSS
- Bootstrap 5
- JavaScript
- AJAX (Fetch API)
- Git and GitHub

## 3. Main Features

### Authentication
- User registration
- User login and logout
- Password hashing
- Role-based access control

### Posts
- Create posts
- View posts
- Edit posts
- Delete posts
- Upload cover images
- Draft and published status

### Categories and Tags
- Create categories
- Edit categories
- Delete categories
- Assign tags to posts

### Comments
- Submit comments
- Admin approval
- Delete comments

### AJAX Search
- Search posts without refreshing the page
- Display search results dynamically

### Dashboard
- Role-based dashboard
- Navigation menu
- Responsive Bootstrap interface

## 4. User Roles

| Role | Permissions |
|---|---|
| Reader | View posts and submit comments |
| Author | Manage their own posts |
| Admin | Manage posts, categories, tags, and comments |

## 5. Installation Guide

### Step 1: Clone the repository

```bash
git clone https://github.com/SSereyboth/Blog-Platform.git
```

### Step 2: Enter the project folder

```bash
cd blog-platform
```

### Step 3: Install PHP dependencies

```bash
composer install
```

### Step 4: Create environment file

```bash
cp .env.example .env
```

On Windows PowerShell, you can also use:

```powershell
Copy-Item .env.example .env
```

### Step 5: Generate application key

```bash
php artisan key:generate
```

### Step 6: Configure MySQL

Create a database named:

`blog_platform`

Update your `.env` file with your own MySQL credentials.

### Step 7: Run migrations

```bash
php artisan migrate
```

### Step 8: Create storage link

```bash
php artisan storage:link
```

### Step 9: Start Laravel

```bash
php artisan serve
```

Open:

http://127.0.0.1:8000

## 6. Developer

Student Final Project

## 7. License

This project was developed for educational purposes.


<!-- <p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT). -->
