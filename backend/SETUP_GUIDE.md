# Daily Bazar Checklist System - Backend Setup & Implementation Guide

## Overview

This is a production-ready Laravel REST API backend for a Daily Bazar Checklist System (SaaS-ready) with complete role-based access control, invoice management, delivery tracking, and reporting capabilities.

## Tech Stack

- **Framework**: Laravel 13.x
- **Database**: MySQL 8.0+
- **Authentication**: Laravel Sanctum (API Token-based)
- **Authorization**: Laravel Policies
- **API**: RESTful with versioning (/api/v1/)
- **Architecture**: Service Layer + Repository Pattern (Controllers → Services → Models)

## System Architecture

### Roles & Permissions

1. **Admin**: Full system access, user management, reports
2. **Employee**: Manage checklists, deliveries, basic operations
3. **Vendor**: Manage own products only
4. **Customer**: View invoices, place orders

### Database Schema

**Core Tables:**
- `users` - System users with role-based access
- `vendors` - Vendor information
- `categories` - Product categories
- `products` - Product catalog with stock management
- `daily_checklists` - Daily operational checklists
- `checklist_items` - Individual items in checklists
- `deliveries` - Delivery tracking
- `invoices` - Customer and vendor invoices
- `invoice_items` - Line items for invoices
- `payments` - Payment records
- `activity_logs` - Audit trail

## Installation & Setup

### 1. Environment Configuration

```bash
# Copy environment file
cp .env.example .env

# Update .env with database configuration:
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dailybazar
DB_USERNAME=root
DB_PASSWORD=
```

### 2. Database Setup

```bash
# Create database
mysql -u root -p -e "CREATE DATABASE dailybazar;"

# Run migrations
php artisan migrate

# Seed database with test data
php artisan db:seed
```

### 3. Generate Application Key

```bash
php artisan key:generate
```

### 4. Install Dependencies

```bash
# Already done, but if needed:
composer install
```

## API Endpoints

### Authentication (`/api/v1/auth`)

```
POST   /auth/register           - Register new user
POST   /auth/login              - Login (returns API token)
POST   /auth/logout             - Logout
GET    /auth/me                 - Get current user
POST   /auth/refresh-token      - Refresh API token
POST   /auth/password-reset-request - Request password reset
```

### Users (`/api/v1/users`)

```
GET    /users                   - List all users (admin/employee only)
GET    /users/{id}              - Get user details
POST   /users                   - Create user (admin only)
PUT    /users/{id}              - Update user (admin or self)
DELETE /users/{id}              - Delete user (admin only)
PATCH  /users/{id}/toggle-active - Toggle user active status
```

### Products (`/api/v1/products`)

```
GET    /products                - List products with filtering
GET    /products/{id}           - Get product details
POST   /products                - Create product (vendor/admin)
PUT    /products/{id}           - Update product (vendor/admin)
DELETE /products/{id}           - Delete product (admin)
GET    /products/low-stock      - Get low stock products
GET    /products/search         - Search products
```

### Categories (`/api/v1/categories`)

```
GET    /categories              - List all categories
GET    /categories/{id}         - Get category with products
POST   /categories              - Create category (admin)
PUT    /categories/{id}         - Update category (admin)
```

### Vendors (`/api/v1/vendors`)

```
GET    /vendors                 - List vendors with filtering
GET    /vendors/{id}            - Get vendor details with products
POST   /vendors                 - Create vendor (admin)
PUT    /vendors/{id}            - Update vendor
```

### Daily Checklists (`/api/v1/checklists`)

```
GET    /checklists              - List checklists
POST   /checklists              - Create checklist
GET    /checklists/{id}         - Get checklist with items
PATCH  /checklists/{id}         - Update checklist notes
POST   /checklists/{id}/complete - Mark checklist complete
GET    /checklists/{id}/stats   - Get checklist statistics
PATCH  /checklists/items/{itemId} - Update checklist item availability
```

### Deliveries (`/api/v1/deliveries`)

```
GET    /deliveries              - List deliveries with filtering
GET    /deliveries/{id}         - Get delivery details
POST   /deliveries              - Create delivery
PATCH  /deliveries/{id}/status  - Update delivery status
GET    /deliveries/pending      - Get pending deliveries
```

### Invoices (`/api/v1/invoices`)

```
GET    /invoices                - List invoices with filtering
GET    /invoices/{id}           - Get invoice with items and payments
POST   /invoices/generate-from-checklist - Auto-generate from checklist
POST   /invoices/{id}/issue     - Issue invoice
POST   /invoices/{id}/cancel    - Cancel invoice
GET    /invoices/unpaid         - Get unpaid invoices
```

### Payments (`/api/v1/payments`)

```
GET    /payments                - List payments
POST   /payments                - Record payment
POST   /payments/{id}/complete  - Complete payment
GET    /payments/invoice/{id}   - Get invoice payments
```

### Reports (`/api/v1/reports`)

```
GET    /reports/sales           - Sales report (daily/weekly/monthly/yearly)
GET    /reports/stock           - Stock report and analysis
GET    /reports/delivery-performance - Delivery performance metrics
GET    /reports/user-activity   - User activity report
GET    /reports/financial       - Financial summary
```

## Authentication

### Token-Based Authentication (Sanctum)

All protected endpoints require the `Authorization` header:

```
Authorization: Bearer {token}
```

### Login Example

```bash
curl -X POST http://localhost:8000/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@example.com",
    "password": "password123"
  }'
```

Response:
```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "user": {...},
    "token": "eyJ0eXAiOiJKV1QiLCJhbGc..."
  }
}
```

## API Response Format

All responses follow a consistent JSON structure:

### Success Response

```json
{
  "success": true,
  "message": "Operation successful",
  "data": {...}
}
```

### Paginated Response

```json
{
  "success": true,
  "data": {
    "current_page": 1,
    "data": [...],
    "total": 100,
    "per_page": 15,
    "last_page": 7
  }
}
```

### Error Response

```json
{
  "success": false,
  "message": "Error description",
  "error": "Detailed error message"
}
```

## Service Layer

The system uses service classes for business logic:

- **UserService** - User management operations
- **ProductService** - Product catalog operations
- **ChecklistService** - Daily checklist management
- **DeliveryService** - Delivery tracking
- **InvoiceService** - Invoice generation and management
- **PaymentService** - Payment processing
- **ReportService** - Analytics and reporting

### Example Service Usage

```php
// In Controller
protected $invoiceService;

public function __construct(InvoiceService $invoiceService)
{
    $this->invoiceService = $invoiceService;
}

public function generateInvoice(Request $request)
{
    $invoice = $this->invoiceService->generateInvoiceFromChecklist(
        checklistId: $request->checklist_id,
        customerId: $request->customer_id,
        customData: [
            'tax_amount' => $request->tax_amount,
            'discount_amount' => $request->discount_amount,
        ]
    );
    
    return response()->json(['data' => $invoice], 201);
}
```

## Model Relationships

```
User → Vendor (belongsTo)
User → DailyChecklists (hasMany)
User → Deliveries (hasMany as employee)
User → Invoices (hasMany as customer)

Vendor → Users (hasMany)
Vendor → Products (hasMany)

Category → Products (hasMany)

Product → Category (belongsTo)
Product → Vendor (belongsTo)
Product → ChecklistItems (hasMany)
Product → InvoiceItems (hasMany)

DailyChecklist → User (belongsTo)
DailyChecklist → ChecklistItems (hasMany)
DailyChecklist → Deliveries (hasMany)
DailyChecklist → Invoices (hasMany)

ChecklistItem → DailyChecklist (belongsTo)
ChecklistItem → Product (belongsTo)

Delivery → User (belongsTo as employee)
Delivery → DailyChecklist (belongsTo)

Invoice → DailyChecklist (belongsTo)
Invoice → User (belongsTo as customer)
Invoice → InvoiceItems (hasMany)
Invoice → Payments (hasMany)

InvoiceItem → Invoice (belongsTo)
InvoiceItem → Product (belongsTo)

Payment → Invoice (belongsTo)
```

## Policies & Authorization

Three main policies control access:

- **UserPolicy** - Admin can manage all users, users can view self
- **ProductPolicy** - Vendors can only manage their products
- **InvoicePolicy** - Admin can manage, customers can view their own

Example:
```php
public function update(User $user, Product $product): bool
{
    return $user->isAdmin() || 
           ($user->isVendor() && $user->vendor_id === $product->vendor_id);
}
```

## Helper Methods in Models

### User Model

```php
$user->isAdmin();      // Check if admin
$user->isEmployee();   // Check if employee
$user->isVendor();     // Check if vendor
$user->isCustomer();   // Check if customer
```

### Product Model

```php
$product->isLowStock();           // Check if stock is low
$product->decreaseStock(10);      // Decrease stock
$product->increaseStock(10);      // Increase stock
```

### DailyChecklist Model

```php
$checklist->isCompleted();        // Check if completed
$checklist->markAsCompleted();    // Mark as complete
```

### Delivery Model

```php
$delivery->isDelivered();         // Check if delivered
$delivery->isPending();           // Check if pending
$delivery->markAsInTransit();     // Mark as in transit
$delivery->markAsDelivered();     // Mark as delivered
```

### Invoice Model

```php
$invoice->isPaid();               // Check if paid
$invoice->isPartiallyPaid();      // Check if partially paid
$invoice->isUnpaid();             // Check if unpaid
$invoice->getTotalPaidAmount();   // Get total paid
$invoice->calculateRemainingAmount(); // Get remaining balance
$invoice->markAsIssued();         // Mark as issued
```

### Payment Model

```php
$payment->isCompleted();          // Check if completed
$payment->isPending();            // Check if pending
$payment->isFailed();             // Check if failed
$payment->markAsCompleted();      // Mark as complete
```

## Running the Application

### Development Server

```bash
# Start Laravel development server
php artisan serve

# Server will be available at http://localhost:8000
```

### Database Migrations

```bash
# Run all migrations
php artisan migrate

# Rollback migrations
php artisan migrate:rollback

# Refresh database (dangerous in production!)
php artisan migrate:refresh --seed
```

## Testing the API

### Using Postman

1. Set base URL: `http://localhost:8000/api/v1`
2. Create a Login request to get token
3. Use token in `Authorization: Bearer {token}` header for other requests

### Using curl

```bash
# Register
curl -X POST http://localhost:8000/api/v1/auth/register \
  -H "Content-Type: application/json" \
  -d '{"name":"User","email":"user@example.com","password":"pass","password_confirmation":"pass","role":"customer"}'

# Login
curl -X POST http://localhost:8000/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@example.com","password":"password123"}'

# Get authenticated endpoint
curl -X GET http://localhost:8000/api/v1/users \
  -H "Authorization: Bearer YOUR_TOKEN"
```

## Production Considerations

1. **Database**: Configure proper MySQL/PostgreSQL in production
2. **CORS**: Update `config/cors.php` for frontend origins
3. **Rate Limiting**: Configure in `app/Http/Middleware/`
4. **Queue Jobs**: Set up queue driver for async operations
5. **Caching**: Configure Redis for caching
6. **Logging**: Monitor logs in `storage/logs/`
7. **Security**: 
   - Use HTTPS in production
   - Set secure environment variables
   - Implement rate limiting
   - Use middleware for API protection

## File Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   └── API/
│   │       ├── AuthController.php
│   │       ├── UserController.php
│   │       ├── ProductController.php
│   │       ├── ChecklistController.php
│   │       ├── DeliveryController.php
│   │       ├── InvoiceController.php
│   │       ├── PaymentController.php
│   │       └── ReportController.php
│   ├── Requests/
│   │   ├── LoginRequest.php
│   │   ├── RegisterRequest.php
│   │   └── PasswordResetRequest.php
│   └── Middleware/
├── Models/
│   ├── User.php
│   ├── Vendor.php
│   ├── Product.php
│   ├── DailyChecklist.php
│   ├── Invoice.php
│   └── ...
├── Services/
│   ├── UserService.php
│   ├── ProductService.php
│   ├── ChecklistService.php
│   ├── InvoiceService.php
│   ├── PaymentService.php
│   ├── DeliveryService.php
│   └── ReportService.php
└── Policies/
    ├── UserPolicy.php
    ├── ProductPolicy.php
    └── InvoicePolicy.php

database/
├── migrations/
│   ├── 0001_01_01_000000_create_users_table.php
│   ├── 2026_04_28_155027_create_categories_table.php
│   ├── 2026_04_28_155027_create_products_table.php
│   └── ...
└── seeders/
    └── DatabaseSeeder.php

routes/
└── api.php

config/
└── sanctum.php
```

## Test Credentials

After running `php artisan db:seed`, use these credentials:

| Role     | Email              | Password     |
|----------|-------------------|--------------|
| Admin    | admin@example.com | password123  |
| Employee | employee1@example.com | password123 |
| Vendor   | vendor@example.com | password123  |
| Customer | customer@example.com | password123 |

## Common Issues & Solutions

### Issue: "SQLSTATE[HY000]: General error: 1030"
**Solution**: Increase MySQL max_allowed_packet or reduce payload size

### Issue: "TokenMismatchException"
**Solution**: Ensure CSRF token is included (or disabled for API routes, which it is)

### Issue: "Unauthorized" on protected routes
**Solution**: Verify token is included in Authorization header and token is valid

### Issue: Migration fails on foreign keys
**Solution**: Ensure tables are created in correct order (vendors before users, categories before products)

## Next Steps

1. Configure frontend URL in `config/cors.php`
2. Set up email notifications in `config/mail.php`
3. Configure queue jobs for report generation
4. Set up automated backups for database
5. Implement additional logging and monitoring
6. Add API rate limiting
7. Set up two-factor authentication

## Support & Maintenance

For issues or questions:
1. Check the error logs in `storage/logs/`
2. Review model relationships and policies
3. Verify database migrations completed successfully
4. Check API response format and status codes

---

**System Version**: 1.0.0  
**Last Updated**: April 28, 2026  
**Framework**: Laravel 13.x
