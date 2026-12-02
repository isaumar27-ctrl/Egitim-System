# Egitim-System

A Laravel-based Learning Management System (LMS) that allows administrators to manage courses and lessons while students can register, browse published courses, enroll in free courses, and access learning materials.

## Features

# Admin

# Admin authentication.

Create, view, update, and delete courses.

Create, view, update, and delete lessons.

Upload lesson documents (PDF, DOC, DOCX).

Manage course and lesson content.

# Students

Student registration and login.

Browse published courses.

Enroll in free courses.

Access available course lessons.

Contact the administrator.

## Technologies Used

PHP

Laravel 12

SQLite

HTML

CSS

JavaScript

Blade Templates

Bootstrap / CSS styling

Brevo SMTP for email delivery

## Installation and Setup

Clone the repository:

git clone YOUR_GITHUB_REPOSITORY_URL

Navigate into the project:

cd Egitim-System

# Install PHP dependencies:

composer install

Install JavaScript dependencies:

npm install

Create your environment file:

cp .env.example .env

Generate the application key:

php artisan key:generate

Configure your SQLite database in the .env file.

Run database migrations:

php artisan migrate

Create the storage link:

php artisan storage:link

Build frontend assets:

npm run build

Start the Laravel development server:

php artisan serve

Visit http://127.0.0.1:8000 in your browser.

## Database

This project uses SQLite as its database.

Database migrations are included in the project.

## License

This project is licensed under the MIT License. See the LICENSE file for details.