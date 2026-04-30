# Daily Bazar API - Quick Reference & Examples

## Base URL
```
http://localhost:8000/api/v1
```

## Authentication Header
```
Authorization: Bearer {your_api_token}
```

---

## 1. AUTHENTICATION ENDPOINTS

### Register
```bash
POST /auth/register
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "SecurePass123",
  "password_confirmation": "SecurePass123",
  "role": "customer"
}
```

### Login
```bash
POST /auth/login
Content-Type: application/json

{
  "email": "admin@example.com",
  "password": "password123"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "user": {
      "id": 1,
      "name": "Admin User",
      "email": "admin@example.com",
      "role": "admin",
      "is_active": true
    },
    "token": "eyJ0eXAiOiJKV1QiLCJhbGc..."
  }
}
```

### Get Current User
```bash
GET /auth/me
Authorization: Bearer {token}
```

---

## 2. PRODUCT MANAGEMENT

### Get All Products
```bash
GET /products?per_page=15&category_id=1&vendor_id=1
Authorization: Bearer {token}

Response:
{
  "success": true,
  "data": {
    "current_page": 1,
    "data": [
      {
        "id": 1,
        "name": "Tomato",
        "sku": "PROD-001",
        "price": "50.00",
        "stock_quantity": 100,
        "is_active": true
      }
    ],
    "total": 10,
    "per_page": 15
  }
}
```

### Create Product (Vendor/Admin)
```bash
POST /products
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Organic Carrot",
  "sku": "PROD-005",
  "category_id": 1,
  "vendor_id": 1,
  "price": 60.00,
  "stock_quantity": 200,
  "min_stock_level": 50,
  "description": "Fresh organic carrots"
}

Response:
{
  "success": true,
  "message": "Product created",
  "data": {
    "id": 5,
    "name": "Organic Carrot",
    "sku": "PROD-005",
    ...
  }
}
```

### Get Low Stock Products
```bash
GET /products/low-stock
Authorization: Bearer {token}

Response:
{
  "success": true,
  "data": [
    {
      "id": 3,
      "name": "Apple",
      "stock_quantity": 5,
      "min_stock_level": 20
    }
  ]
}
```

---

## 3. DAILY CHECKLISTS

### Create Checklist
```bash
POST /checklists
Authorization: Bearer {token}
Content-Type: application/json

{
  "checklist_date": "2026-04-28",
  "notes": "Daily market inventory check",
  "items": [
    {"product_id": 1, "required_quantity": 100},
    {"product_id": 2, "required_quantity": 150},
    {"product_id": 3, "required_quantity": 80}
  ]
}

Response:
{
  "success": true,
  "message": "Checklist created",
  "data": {
    "id": 1,
    "user_id": 2,
    "checklist_date": "2026-04-28",
    "status": "pending",
    "items": [...]
  }
}
```

### Update Checklist Item
```bash
PATCH /checklists/items/{itemId}
Authorization: Bearer {token}
Content-Type: application/json

{
  "availability_status": "available",
  "actual_quantity": 95,
  "remarks": "Some units damaged"
}
```

### Get Checklist Stats
```bash
GET /checklists/{checklistId}/stats
Authorization: Bearer {token}

Response:
{
  "success": true,
  "data": {
    "total_items": 3,
    "available": 2,
    "unavailable": 1,
    "pending": 0,
    "completion_percentage": 66.67
  }
}
```

### Complete Checklist
```bash
POST /checklists/{checklistId}/complete
Authorization: Bearer {token}

Response:
{
  "success": true,
  "message": "Checklist completed",
  "data": {
    "id": 1,
    "status": "completed",
    "completed_at": "2026-04-28T15:30:45.000000Z"
  }
}
```

---

## 4. INVOICES

### Generate Invoice from Checklist
```bash
POST /invoices/generate-from-checklist
Authorization: Bearer {token}
Content-Type: application/json

{
  "checklist_id": 1,
  "customer_id": 4,
  "tax_amount": 100,
  "discount_amount": 50,
  "notes": "Invoice for daily order"
}

Response:
{
  "success": true,
  "message": "Invoice generated",
  "data": {
    "id": 1,
    "invoice_number": "INV-202604-00001",
    "subtotal": "5000.00",
    "tax_amount": "100.00",
    "discount_amount": "50.00",
    "total_amount": "5050.00",
    "payment_status": "unpaid",
    "items": [
      {
        "product_id": 1,
        "quantity": 95,
        "unit_price": "50.00",
        "total_price": "4750.00"
      }
    ]
  }
}
```

### Issue Invoice
```bash
POST /invoices/{invoiceId}/issue
Authorization: Bearer {token}

Response:
{
  "success": true,
  "message": "Invoice issued",
  "data": {
    "id": 1,
    "invoice_status": "issued"
  }
}
```

### Get Unpaid Invoices
```bash
GET /invoices/unpaid
Authorization: Bearer {token}

Response:
{
  "success": true,
  "data": {
    "current_page": 1,
    "data": [
      {
        "id": 1,
        "invoice_number": "INV-202604-00001",
        "total_amount": "5050.00",
        "payment_status": "unpaid"
      }
    ]
  }
}
```

---

## 5. PAYMENTS

### Record Payment
```bash
POST /payments
Authorization: Bearer {token}
Content-Type: application/json

{
  "invoice_id": 1,
  "amount": 2500.00,
  "payment_method": "cash",
  "transaction_id": null
}

Response:
{
  "success": true,
  "message": "Payment recorded",
  "data": {
    "id": 1,
    "invoice_id": 1,
    "amount": "2500.00",
    "status": "pending"
  }
}
```

### Complete Payment
```bash
POST /payments/{paymentId}/complete
Authorization: Bearer {token}

Response:
{
  "success": true,
  "message": "Payment completed",
  "data": {
    "id": 1,
    "status": "completed",
    "paid_at": "2026-04-28T15:45:30.000000Z"
  }
}
```

---

## 6. DELIVERIES

### Create Delivery
```bash
POST /deliveries
Authorization: Bearer {token}
Content-Type: application/json

{
  "employee_id": 2,
  "checklist_id": 1,
  "delivery_address": "Customer Home, Road 5, Dhaka",
  "customer_name": "Ahmed Khan",
  "customer_phone": "01700000123",
  "notes": "Deliver before 5 PM"
}

Response:
{
  "success": true,
  "message": "Delivery created",
  "data": {
    "id": 1,
    "status": "pending",
    "assigned_at": "2026-04-28T10:00:00.000000Z"
  }
}
```

### Update Delivery Status
```bash
PATCH /deliveries/{deliveryId}/status
Authorization: Bearer {token}
Content-Type: application/json

{
  "status": "delivered"
}

Response:
{
  "success": true,
  "message": "Status updated",
  "data": {
    "id": 1,
    "status": "delivered",
    "delivered_at": "2026-04-28T15:30:00.000000Z"
  }
}
```

### Get Pending Deliveries
```bash
GET /deliveries/pending
Authorization: Bearer {token}

Response:
{
  "success": true,
  "data": {
    "current_page": 1,
    "data": [
      {
        "id": 1,
        "customer_name": "Ahmed Khan",
        "delivery_address": "...",
        "status": "pending"
      }
    ]
  }
}
```

---

## 7. REPORTS

### Sales Report
```bash
GET /reports/sales?period=month
Authorization: Bearer {token}

Response:
{
  "success": true,
  "data": {
    "period": "month",
    "total_invoices": 45,
    "total_amount": "225000.00",
    "total_tax": "2250.00",
    "total_discount": "500.00",
    "payment_statuses": {
      "paid": 35,
      "partial": 5,
      "unpaid": 5
    },
    "daily_breakdown": [...]
  }
}
```

### Stock Report
```bash
GET /reports/stock
Authorization: Bearer {token}

Response:
{
  "success": true,
  "data": {
    "total_products": 10,
    "total_stock_value": "50000.00",
    "low_stock_count": 2,
    "out_of_stock": 0,
    "by_category": [...],
    "by_vendor": [...]
  }
}
```

### Delivery Performance Report
```bash
GET /reports/delivery-performance?period=week
Authorization: Bearer {token}

Response:
{
  "success": true,
  "data": {
    "period": "week",
    "total_deliveries": 25,
    "delivered": 23,
    "pending": 1,
    "in_transit": 1,
    "cancelled": 0,
    "success_rate": 92.0,
    "by_employee": [...]
  }
}
```

### Financial Summary
```bash
GET /reports/financial?period=month
Authorization: Bearer {token}

Response:
{
  "success": true,
  "data": {
    "period": "month",
    "total_invoiced": "225000.00",
    "total_paid": "180000.00",
    "total_pending": "45000.00",
    "total_tax_collected": "2250.00",
    "total_discount_given": "500.00",
    "average_invoice_value": "5000.00"
  }
}
```

---

## ERROR RESPONSES

### Validation Error
```json
{
  "success": false,
  "message": "Validation failed",
  "error": "The email field is required"
}
```

### Authorization Error
```json
{
  "success": false,
  "message": "This action is unauthorized",
  "error": "Unauthorized"
}
```

### Not Found Error
```json
{
  "success": false,
  "message": "Resource not found",
  "error": "No query results found"
}
```

---

## QUERY PARAMETERS

### Pagination
```
?per_page=20&page=2
```

### Filtering
```
?status=pending&role=admin&active=true
```

### Sorting (via query params)
```
?sort_by=created_at&sort_order=desc
```

---

**Last Updated**: April 28, 2026
