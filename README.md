# FoodieGo – Online Food Ordering and Restaurant Management System

## 1. Project Description

FoodieGo is a web-based Online Food Ordering and Restaurant Management System developed using Laravel. It allows customers to browse available food items, add products to their shopping cart, place orders, select payment methods, and monitor their order status.

The system also provides management features for administrators, kitchen staff, and delivery riders.

## 2. Project Objectives

- Develop an online food ordering platform.
- Allow customers to browse and order food online.
- Manage food categories and menu items.
- Provide order and payment management.
- Allow kitchen staff to update food preparation status.
- Allow riders to manage deliveries.
- Provide administrators with reports and system management tools.

## 3. Technologies Used

- PHP 8.3+
- Laravel 13
- MySQL / database configuration supported by Laravel
- HTML
- CSS3
- JavaScript
- Blade Templates
- Vite
- Composer
- Node.js and NPM

## 4. Main Features

### Customer
- Register and log in.
- Browse food menu.
- View food details.
- Add items to cart.
- Update or remove cart items.
- Checkout using Cash on Delivery or GCash.
- View order history.
- Track order status.
- Update profile information.

### Administrator
- View dashboard.
- Manage categories.
- Manage menu items.
- Manage user accounts.
- Manage customer orders.
- Verify recorded payments.
- Assign delivery riders.
- View sales reports.

### Kitchen Staff
- View orders.
- Update order preparation status.
- Record order status notes.

### Delivery Rider
- View delivery assignments.
- Update delivery status.
- Mark orders as delivered.

## 5. Project Structure

```text
finals_project/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   ├── Middleware/
│   │   └── Requests/
│   ├── Models/
│   ├── Policies/
│   ├── Services/
│   └── Support/
├── bootstrap/
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
│   ├── auth.php
│   └── web.php
├── storage/
├── tests/
├── composer.json
├── package.json
└── README.md
```

## 6. Installation Guide

### Requirements
- PHP 8.3 or higher
- Composer
- Node.js and NPM
- MySQL or another configured Laravel database
- Laragon or another PHP development environment

### Steps

1. Clone the repository.

```bash
git clone https://github.com/shio12345/foodiego.git
cd finals_project
```

2. Install PHP dependencies.

```bash
composer install
```

3. Install frontend dependencies.

```bash
npm install
```

4. Create the environment file.

```bash
cp .env.example .env
```

On Windows PowerShell, use:

```powershell
Copy-Item .env.example .env
```

5. Generate the application key.

```bash
php artisan key:generate
```

6. Configure the database credentials in `.env`.

7. Run database migrations.

```bash
php artisan migrate
```

8. Insert sample data when needed.

```bash
php artisan db:seed
```

9. Build frontend assets.

```bash
npm run build
```

10. Start the development server.

```bash
php artisan serve
```

Open `http://127.0.0.1:8000` in your browser.

### Demo Accounts

The seeder creates the following accounts (password: `password`):

| Role | Email |
| --- | --- |
| Administrator | `admin@foodiego.test` |
| Kitchen Staff | `kitchen@foodiego.test` |
| Delivery Rider | `rider@foodiego.test` |

## 7. Testing

Run automated tests using:

```bash
php artisan test
```

The project includes feature tests for customer ordering, checkout, payments, order tracking, role permissions, and administrative operations.

## 8. Production Deployment

Before deployment:

- Configure production environment variables.
- Set `APP_ENV=production`.
- Set `APP_DEBUG=false`.
- Configure the production database.
- Build frontend assets.
- Run database migrations.
- Configure persistent file storage.
- Generate a public domain and configure HTTPS.

Never upload the `.env` file or expose database credentials.

## 9. Developers

**Project Name:** FoodieGo  
**Project Type:** Online Food Ordering and Restaurant Management System  
**Framework:** Laravel  
**Database:** Configured relational database

## 10. License

This project is developed for academic purposes.
