# Daily Bazar - E-Commerce System

A complete SaaS web application for managing daily bazar operations with product management, invoicing, checklists, deliveries, and reporting.

**Status**: ✅ Fully Functional

---

## Project Setup

### Requirements

- **PHP**: 8.3 or higher
- **Node.js**: 18 or higher
- **MySQL**: 8.0 or higher
- **Composer**: Dependency manager for PHP
- **npm**: Package manager for Node.js

---

## Backend Setup

### 1. Install PHP Dependencies

```bash
cd backend
composer install
```

### 2. Configure Environment

```bash
# Copy environment template
cp .env.example .env

# Generate application key
php artisan key:generate
```

Update `.env` with your database configuration:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ecommerce
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Setup Database

```bash
# Run migrations
php artisan migrate

# Seed with test data
php artisan db:seed
```

### 4. Install Frontend Build Tools

```bash
npm install --ignore-scripts
npm run build
```

### 5. Start Backend Server

```bash
php artisan serve
```

Backend runs at: **http://localhost:8000**

Default login:
- Email: `admin@example.com`
- Password: `password`

---

## Frontend Setup

### 1. Access Frontend

The frontend is served from the backend's `public/` directory.

Open browser: **http://localhost:8000**

### 2. No Additional Installation Needed

The frontend is vanilla HTML, CSS, and JavaScript. No npm setup required for frontend.

### 3. Connection to Backend

The frontend automatically connects to the backend API at `http://localhost:8000/api/v1/`

---

## Commands

### Backend

```bash
cd backend

# Development server
php artisan serve

# Run all servers (with hot reload)
npm run dev

# Run tests
npm run test

# Database operations
php artisan migrate          # Run migrations
php artisan db:seed         # Seed test data
php artisan tinker          # Interactive shell
```

### Frontend

```bash
cd backend

# Build frontend assets
npm run build

# Development with hot reload (runs with backend)
npm run dev
```

---

## Features

- **Authentication**: Sanctum token-based API authentication
- **User Roles**: Admin, Employee, Vendor, Customer
- **Products**: Manage product catalog with categories and stock
- **Invoices**: Generate, track, and manage invoices
- **Checklists**: Daily operational checklists with item tracking
- **Deliveries**: Track and manage deliveries
- **Reports**: Sales, stock, delivery, and financial analytics
- **Activity Logs**: Complete audit trail

---

## Project Structure

```
ecommerce/
├── backend/                  # Laravel REST API
│   ├── app/
│   │   ├── Http/Controllers/ # API controllers
│   │   ├── Models/           # Eloquent models
│   │   ├── Services/         # Business logic
│   │   └── Policies/         # Authorization
│   ├── database/
│   │   ├── migrations/       # Database schema
│   │   └── seeders/          # Test data
│   ├── config/               # Configuration files
│   ├── routes/api.php        # API routes
│   ├── storage/              # Logs and cache
│   └── public/               # Frontend assets
│
├── frontend/                 # Frontend files (vanilla JS)
│   ├── index.html            # Login page
│   ├── dashboard.html        # Main application
│   ├── css/styles.css        # Styling
│   ├── js/
│   │   ├── api.js           # API client
│   │   ├── auth.js          # Authentication
│   │   ├── ui.js            # UI utilities
│   │   └── app.js           # App logic
│   └── pages/                # Feature pages
│
└── README.md                 # This file
```

---

## API Documentation

See [backend/API_REFERENCE.md](backend/API_REFERENCE.md) for complete API documentation.

---

## Troubleshooting

**Port 8000 in use?**
```bash
php artisan serve --port=8001
```

**Database connection error?**
Check `.env` database configuration and ensure MySQL is running.

**Missing dependencies?**
```bash
# Backend
cd backend
composer install
npm install --ignore-scripts

# Make sure vendor folder is not gitignored
```

**Clear cache if needed:**
```bash
cd backend
php artisan cache:clear
php artisan config:clear
```

---

## License

MIT
