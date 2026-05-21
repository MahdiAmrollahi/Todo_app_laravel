# Todo App

A simple practice project built with Laravel for managing todos and categories. This project was created to practice core Laravel concepts such as routing, controllers, models, migrations, validation, relationships, Blade views, and file uploads.

## About The Project

This application allows users to create daily todos with a title, description, image, and category. Each todo belongs to a category and can be viewed, edited, deleted, or marked as completed.

The main goal of this project is learning and practicing CRUD operations, MVC structure, Blade templating, and basic Laravel application flow.

## Features

- List todos with pagination
- Create new todos with image upload
- View todo details
- Edit todos
- Delete todos
- Mark todos as completed
- Manage categories
- Create, edit, and delete categories
- Connect each todo to a category
- Form validation using Laravel Validation
- Soft delete support for todos and categories

## Tech Stack

- PHP 8.3+
- Laravel 13
- Blade
- Vite
- Tailwind CSS
- MySQL or SQLite
- Composer
- NPM

## Requirements

Make sure you have the following installed before running the project:

- PHP
- Composer
- Node.js and NPM
- MySQL, SQLite, or another supported database

## Installation

Clone the repository:

```bash
git clone https://github.com/your-username/todo-app.git
cd todo-app
```

Install PHP dependencies:

```bash
composer install
```

Install frontend dependencies:

```bash
npm install
```

Create the environment file:

```bash
cp .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

Configure your database settings in the `.env` file, then run the migrations:

```bash
php artisan migrate
```

Create the storage link for uploaded images:

```bash
php artisan storage:link
```

Start the Laravel development server:

```bash
php artisan serve
```

In another terminal, start Vite:

```bash
npm run dev
```

The application will be available at:

```text
http://127.0.0.1:8000
```

## Project Structure

```text
app/Http/Controllers
├── TodoController.php
└── CategoryContoller.php

app/Models
├── Todo.php
└── Category.php

resources/views
├── todos
├── categories
└── layout

routes
└── web.php
```

## Learning Goals

This project was built for practice and focuses on:

- Building CRUD functionality with Laravel
- Working with Blade templates
- Defining web routes
- Using controllers to handle application logic
- Creating models and migrations
- Working with database relationships
- Uploading and displaying images
- Validating form data
- Understanding the structure of a Laravel project

## Project Status

This is a learning project and is not intended for production use. The main purpose is to practice Laravel fundamentals and improve backend development skills.

## Author

Created by Mahdi as a Laravel practice project for GitHub.
