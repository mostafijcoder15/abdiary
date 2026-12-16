# Arbitrator's Diary Management System

A web-based Arbitrator's Diary Management System designed to organize and manage arbitration-related diary records and administrative activities.

## Project Information

- **Project Name:** Arbitrator's Diary
- **Backend:** Laravel
- **Programming Language:** PHP 8.2
- **Database:** MySQL
- **Frontend:** JavaScript
- **Application Type:** Web Application

## Technology Stack

| Technology | Purpose |
|---|---|
| PHP 8.2 | Server-side programming |
| Laravel | Backend framework |
| MySQL | Database management |
| JavaScript | Frontend interactivity |

## Features

- User Authentication
- User Account Management
- Arbitrator's Diary Management
- Administrative Management
- Organized Diary Records

*Note: Feature descriptions should be updated according to the actual implemented modules.*

## Requirements

- PHP 8.2 or higher
- Composer
- MySQL 8.0 or compatible MariaDB
- Node.js and NPM
- Laravel-compatible web server

## Installation

### 1. Clone the Repository

```bash
git clone YOUR_REPOSITORY_URL
cd your-project-directory
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Configure Environment

```bash
cp .env.example .env
```

Update your `.env` file with your MySQL database credentials:

```env
APP_NAME="Arbitrator's Diary"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Run Database Migrations

```bash
php artisan migrate
```

### 6. Install Frontend Dependencies

```bash
npm install
npm run build
```

### 7. Start the Development Server

```bash
php artisan serve
```

Visit:

```text
http://127.0.0.1:8000
```

## Production Application

[Arbitrator's Diary](https://abdiary.lawsuitbd.com/login)

## Developer

**Web Solution IT Ltd**

## License

This project is proprietary software. Unauthorized copying, distribution, or commercial use is prohibited without permission from the respective owner.
