# Agro – Agricultural Management Dashboard

Agro is a Laravel-based agricultural management dashboard designed to help organizations manage key agricultural records including farmers, livestock, crop fields, and system users. The application provides full CRUD functionality across all major modules, with controllers, models, and views for each entity.

---

## Screenshots

```md
![Dashboard](screenshots/login.png)
![Livestock](screenshots/new-farmer.png)
```

## Features

### Dashboard

The dashboard shows a summary of livestock, users, farmers and fields, that have been captured in the system

### User Management
- Create, update, delete, and view users.
- Authentication via built-in Laravel features.
- Defined in `app/Models/User.php`.

### Farmer Management
Manage farmers and their key details including:
- Name  
- Email  
- Phone  
- Address  
- Specialty  
- Status  

Model: `app/Models/Farmer.php`

### Field Management
Record and track fields with:
- Field name  
- Size (`decimal:2`)  
- Crop type  
- Location  
- Status  

Model: `app/Models/Field.php`

### Livestock Management
Track livestock information including:
- Type  
- Tag Number  
- Breed  
- Weight (`decimal:2`)  
- Age (integer)  
- Health Status  
- Location  
- Status  

Model: `app/Models/Livestock.php`

---

## Application Structure

```
app/app/
 ├── Models/
 │    ├── User.php
 │    ├── Farmer.php
 │    ├── Field.php
 │    └── Livestock.php
 ├── Http/
 │    └── Controllers/
 │          ├── UsersController.php
 │          ├── FarmersController.php
            |── AuthController.php
 │          ├── FieldsController.php
 │          └── LivestockController.php
resources/
 └── views/
       ├── farmers/
       ├── fields/
       ├── livestock/
       └── users/
```

Each entity includes:
- CRUD controllers  
- CRUD Blade views  
- Model definitions  
- Database structure via migrations  

---

## Database 

The project uses a MySQL Database, and the migration files are in app/database/migrations

---

## Requirements

- PHP >= 8.0  
- Laravel >= 10  
- Composer  
- MySQL

---

## Installation

```bash
# Clone the project
git clone https://github.com/duncanmudulo/agro.git

cd agro/app

# Install dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate key
php artisan key:generate

# Configure DB in .env

# Run migrations
php artisan migrate

# Start the development server
php artisan serve
```

---

## Authentication

Agro uses Laravel's built-in authentication system.  
Users can register and log in to access the dashboard and features.





