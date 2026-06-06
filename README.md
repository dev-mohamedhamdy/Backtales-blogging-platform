<p align="center">
  <picture>
    <source media="(prefers-color-scheme: dark)" srcset="public/assets/images/logo-light.png">
    <source media="(prefers-color-scheme: light)" srcset="public/assets/images/logo.png">
    <img src="public/assets/images/logo.png" width="400" alt="Backtales Blog Logo">
  </picture>
</p>

<p align="center">
  A multilingual content management and blogging platform built with Laravel 11.
</p>

---

## Overview

Backtales Blog is a modern multilingual blogging platform built with Laravel 11, designed to provide a complete content publishing experience for both readers and administrators.

The platform includes a public-facing blog, user authentication system, social login integration, interactive engagement features, and a powerful role-based admin dashboard for managing content, users, reports, settings, and communication channels.

## Features

- Public blog pages for home, posts, authors, categories, tags, search, contact, about, and help.
- Email subscription capture and subscriber management.
- User authentication with registration, sign in, sign out, password reset, email verification, and Google/Facebook Socialite login.
- User profile and account settings pages.
- Post interactions: likes, saves, shares, comments, comment likes/dislikes, comment reports, and author follows.
- Page and post analytics system with dedicated view tracking for website pages and blog articles through database-backed tracking tables and AJAX-powered counters.
- Bilingual post management with Arabic and English translations support.
- Admin dashboard with separate `admin` guard and localized dashboard routes.
- Admin management with owner/admin/writer/request roles, account approval, suspension handling, owner verification for sensitive changes, and role-based gates.
- Content management for posts, categories, tags, website settings, home page settings, contact settings, and about page settings.
- Contact inbox with message status updates, deletion, IP blocking support, and Gmail reply links.
- Real-time dashboard notifications for contact messages and reports through private broadcast channels.
- Queued mail notifications for authentication, security, login, password, daily activity, and weekly report workflows.
- Scheduled daily activity and weekly report jobs using the Laravel scheduler.
- English and Arabic localization with localized route prefixes.
- Page and post view tracking tables and AJAX endpoints.

## Tech Stack

### Backend
- PHP ^8.2
- Laravel Framework 11

### Frontend
- Blade
- Bootstrap 5
- JavaScript
- jQuery
- AJAX
- CSS3

### UI & Vendor Libraries
- Bootstrap Icons
- Font Awesome
- ApexCharts
- Quill
- Plyr
- GLightbox
- OverlayScrollbars
- Tiny Slider
- Sticky JS
- Vanilla LazyLoad

### Database
- MySQL

### Queues
- Laravel Queues
- Database Queue Driver

### Broadcasting
- Laravel Broadcasting
- Private Channels
- Pusher

### Localization
- mcamara/laravel-localization
- spatie/laravel-translatable

### Authentication
- Multi-Guard Authentication
- Laravel Session Guards
- Laravel Socialite (OAuth)

### Notifications
- Laravel Notifications
- mckenziearts/laravel-notify

## Requirements

- PHP `8.2` or higher  
- Composer  
- MySQL database  
- A mail transport for real email delivery  
- Queue worker for asynchronous emails and scheduled reports  
- Optional: Pusher credentials for real-time dashboard broadcasting  

## Installation

### 1. Clone Repository
Download the project source code from GitHub and navigate to the project directory.

```bash
git clone https://github.com/DEVxMohamed/backtales-blog.git

cd backtales-blog
```

### 2. Install PHP dependencies
Install all required Composer packages.

```bash
composer install
```

### 3. Create environment file
Copy the example environment configuration file.

```bash
cp .env.example .env
```

### 4. Generate application key
Generate the Laravel application encryption key.

```bash
php artisan key:generate
```

### 5. Configure database (MySQL)
Set your MySQL database credentials inside the .env file.

```bash
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 6. Run database migrations
Create all required database tables.

```bash
php artisan migrate
```

### 7. Create storage link
Link the storage folder to the public directory for file access.
```bash
php artisan storage:link
```

## Run Project

### 1. Start Laravel development server
Run the local Laravel application.
```bash
php artisan serve
```

### 2. Start Queue Worker
Process background jobs such as emails, notifications, and other asynchronous tasks.
```bash
php artisan queue:work
```

### 3. Run Scheduled Tasks
Execute Laravel scheduled commands and cron-based jobs.
```bash
php artisan schedule:work
```
## Additional Recommended Environment Variables

The following environment variables are recommended for better scalability, debugging, deployment, and production readiness.

| Variable                      | Description                                      |
| ----------------------------- | ------------------------------------------------ |
| `APP_TIMEZONE`                | Application timezone                             |
| `APP_FALLBACK_LOCALE`         | Fallback locale used when translation is missing |
| `APP_FAKER_LOCALE`            | Faker locale for seeders and factories           |
| `PHP_CLI_SERVER_WORKERS`      | Number of PHP CLI server workers                 |
| `BCRYPT_ROUNDS`               | Password hashing rounds                          |
| `LOG_CHANNEL`                 | Logging channel                                  |
| `LOG_LEVEL`                   | Application logging level                        |
| `SESSION_DRIVER`              | Session storage driver                           |
| `SESSION_LIFETIME`            | Session lifetime in minutes                      |
| `SESSION_DOMAIN`              | Session domain                                   |
| `CACHE_STORE`                 | Cache driver                                     |
| `CACHE_PREFIX`                | Cache key prefix                                 |
| `REDIS_CLIENT`                | Redis client package                             |
| `REDIS_HOST`                  | Redis server host                                |
| `REDIS_PORT`                  | Redis server port                                |
| `FILESYSTEM_DISK`             | Default filesystem disk                          |
| `AWS_ACCESS_KEY_ID`           | AWS access key                                   |
| `AWS_SECRET_ACCESS_KEY`       | AWS secret key                                   |
| `AWS_DEFAULT_REGION`          | AWS region                                       |
| `AWS_BUCKET`                  | AWS S3 bucket name                               |
| `AWS_USE_PATH_STYLE_ENDPOINT` | Enable path-style endpoint support               |
| `BROADCAST_CONNECTION`        | Broadcasting driver                              |
| `PUSHER_APP_ID`               | Pusher application ID                            |
| `PUSHER_APP_KEY`              | Pusher application key                           |
| `PUSHER_APP_SECRET`           | Pusher application secret                        |
| `PUSHER_APP_CLUSTER`          | Pusher cluster region                            |
| `FACEBOOK_CallBack_URL`       | Facebook OAuth callback URL                      |
| `GOOGLE_CallBack_URL`         | Google OAuth callback URL                        |
| `VITE_APP_NAME`               | Frontend application name for Vite               |

## Optional Production Variables

These variables are recommended in production environments:

| Variable                             | Description                          |
| ------------------------------------ | ------------------------------------ |
| `APP_DEBUG=false`                    | Disable debug mode in production     |
| `QUEUE_CONNECTION=redis`             | Use Redis queue driver in production |
| `SESSION_SECURE_COOKIE=true`         | Force secure cookies over HTTPS      |
| `SESSION_SAME_SITE=lax`              | Improve session security             |
| `LOG_LEVEL=error`                    | Reduce log verbosity in production   |
| `CACHE_STORE=redis`                  | High-performance cache driver        |
| `FILESYSTEM_DISK=s3`                 | Store files on Amazon S3             |
| `QUEUE_FAILED_DRIVER=database-uuids` | Store failed queue jobs              |
| `SCOUT_DRIVER`                       | Laravel Scout search driver          |
| `MEILISEARCH_HOST`                   | Meilisearch server URL               |
| `REVERB_APP_ID`                      | Laravel Reverb application ID        |
| `REVERB_APP_KEY`                     | Laravel Reverb key                   |
| `REVERB_APP_SECRET`                  | Laravel Reverb secret                |

## Security Notes

* Never commit the `.env` file to version control.
* Use `.env.example` instead.
* Rotate API keys and OAuth secrets regularly.
* Use strong passwords in production environments.
* Set `APP_DEBUG=false` in production.

## Project Structure

```text
app/
├── Events/
│   └── Web/                   Broadcasting events for real-time notifications and interactions
│
├── Http/
│   ├── Controllers/
│   │   ├── Dashboard/         Admin dashboard controllers and management logic
│   │   └── Web/               Public website and user-facing controllers
│   │
│   ├── Middleware/
│   │   ├── Dashboard/         Middleware for admin access control and dashboard protection
│   │   └── Web/               Middleware for localization, authentication, and user restrictions
│   │
│   └── Requests/
│       ├── Dashboard/         Validation rules for dashboard forms and admin actions
│       └── Web/               Validation rules for website forms and user requests
│
├── Jobs/
│   ├── Auth/                  Background jobs related to authentication and email verification
│   └── Dashboard/             Queued jobs for reports, notifications, and scheduled tasks
│
├── Models/
│   ├── Dashboard/             Models for admins, settings, categories, and dashboard entities
│   └── Web/                   Models for users, posts, comments, interactions, and pages
│
├── Notifications/
│   ├── Dashboard/             Admin notifications and system alerts
│   └── Web/                   User email notifications and public alerts
│
├── Rules/
│   ├── Dashboard/             Custom validation rules used in dashboard operations
│   └── Web/                   Custom validation rules for public website forms
│
└── Traits/
    ├── Dashboard/             Reusable dashboard-related controller traits
    └── Web/                   Shared traits for frontend and user-related features

bootstrap/
└── app.php                    Laravel 11 bootstrap configuration, routing, and middleware registration

config/                         Application, authentication, broadcasting, queue, cache, and service configuration files

database/
├── migrations/                Database schema and table structure definitions
├── factories/                 Model factories for testing and seeding
└── seeders/                   Database seeders with demo and initial data

lang/
├── ar/
│   ├── Dashboard/             Arabic translations for dashboard interfaces
│   └── Web/                   Arabic translations for frontend pages
│
└── en/
    ├── Dashboard/             English translations for dashboard interfaces
    └── Web/                   English translations for frontend pages

public/
└── assets/                    Compiled frontend assets, images, stylesheets, and vendor libraries

resources/
├── views/
│   ├── Dashboard/             Blade templates for the admin dashboard
│   ├── vendor/                Published package and third-party views
│   └── Web/                   Blade templates for the public website and authentication pages
│
└── js/                        Frontend JavaScript resources and modules

routes/
├── admin-auth.php             Authentication routes for admin accounts
├── admin.php                  Admin dashboard and management routes
├── channels.php               Broadcasting channel authorization routes
├── console.php                Artisan console command route definitions
├── web-auth.php               Authentication routes for website users
└── web.php                    Main website routes and public pages

storage/                        Application logs, cached files, sessions, and generated uploads
```

## Additional Commands

```bash id="n7k2vx"
# Database
php artisan migrate                  # Run database migrations

# Queue Workers
php artisan queue:work               # Process queued jobs
php artisan queue:listen --tries=1   # Listen for queued jobs with retry support

# Failed Jobs Management
php artisan queue:failed             # Display failed queue jobs
php artisan queue:retry all          # Retry all failed jobs

# Scheduled Tasks
php artisan schedule:run             # Run scheduled tasks manually

# Application Optimization
php artisan optimize                 # Cache routes, config, and compiled files
php artisan optimize:clear           # Clear all cached files

# Debugging
php artisan pail                     # Stream Laravel logs in real time
php artisan tinker                   # Open Laravel interactive shell

# Code Quality
vendor/bin/pint                      # Format code using Laravel Pint
```

## Architectural Notes

* The application follows a clear separation between the public website and the admin dashboard through dedicated route groups, controllers, middleware, requests, views, and translations.

* Route localization is implemented using Laravel Localization, where public routes are prefixed by the active locale and dashboard routes are mounted under `{locale}/dashboard`.

* The system uses two independent authentication guards:

  * `web` for public website users
  * `admin` for dashboard administrators

* Admin authorization is managed through Laravel Gates and role-based access control.

* Supported admin roles are:

  * `owner`
  * `admin`
  * `writer`
  * `pending`

* The first registered administrator is automatically promoted to the `owner` role.

* Real-time notifications and broadcasting are powered by Pusher through private broadcast channels.

* Private broadcast channels such as `contact-messages` and `report-channel` are restricted to authorized dashboard administrators.

* Background processing is handled using Laravel Queues for emails, reports, notifications, and asynchronous tasks.

* Scheduled tasks are managed using Laravel Scheduler with the `Africa/Cairo` timezone configuration.

* Daily activity jobs run automatically at `00:05`, while weekly reports are generated every Friday at `00:00`.

* Form validation is centralized using Laravel Form Request classes to keep controllers clean and maintainable.

* The project follows a server-rendered architecture based on Blade templates without a dedicated REST API layer.

* AJAX interactions are handled through localized web routes instead of separate API endpoints.

* Redis is used for caching and queue optimization to improve application performance and responsiveness.

* The application structure follows Laravel 11 conventions and is designed for scalability and maintainability.