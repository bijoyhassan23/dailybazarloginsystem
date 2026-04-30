# Daily Bazar API - Frontend Integration Guide

This guide covers how to integrate the Daily Bazar REST API into your frontend application.

## Base URL

```
http://localhost:8000/api/v1
```

For production:
```
https://yourdomain.com/api/v1
```

---

## Authentication Flow

### Step 1: Login

Send user credentials to get API token:

```javascript
// JavaScript / Fetch API
async function login(email, password) {
  const response = await fetch('http://localhost:8000/api/v1/auth/login', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
    },
    body: JSON.stringify({
      email: email,
      password: password
    })
  });

  const data = await response.json();
  
  if (data.success) {
    // Store token in localStorage
    localStorage.setItem('api_token', data.data.token);
    localStorage.setItem('user', JSON.stringify(data.data.user));
    return data.data;
  } else {
    throw new Error(data.error);
  }
}
```

### Step 2: Use Token in Requests

Include token in Authorization header for all protected requests:

```javascript
async function makeAuthenticatedRequest(endpoint, method = 'GET', body = null) {
  const token = localStorage.getItem('api_token');
  
  const options = {
    method: method,
    headers: {
      'Content-Type': 'application/json',
      'Authorization': `Bearer ${token}`
    }
  };

  if (body) {
    options.body = JSON.stringify(body);
  }

  const response = await fetch(`http://localhost:8000/api/v1${endpoint}`, options);
  return await response.json();
}
```

### Step 3: Handle Token Expiration

```javascript
async function refreshToken() {
  const response = await fetch('http://localhost:8000/api/v1/auth/refresh-token', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'Authorization': `Bearer ${localStorage.getItem('api_token')}`
    }
  });

  const data = await response.json();
  
  if (data.success) {
    localStorage.setItem('api_token', data.data.token);
  } else {
    // Token expired, redirect to login
    localStorage.removeItem('api_token');
    window.location.href = '/login';
  }
}
```

---

## Making API Requests

### GET Request (Fetch Data)

```javascript
// Get all products
async function getProducts(page = 1, perPage = 15) {
  const response = await makeAuthenticatedRequest(
    `/products?page=${page}&per_page=${perPage}`
  );
  return response.data;
}

// Get single product
async function getProduct(productId) {
  const response = await makeAuthenticatedRequest(`/products/${productId}`);
  return response.data;
}
```

### POST Request (Create Data)

```javascript
// Create new product
async function createProduct(productData) {
  const response = await makeAuthenticatedRequest(
    '/products',
    'POST',
    {
      name: productData.name,
      sku: productData.sku,
      category_id: productData.categoryId,
      vendor_id: productData.vendorId,
      price: productData.price,
      stock_quantity: productData.stockQuantity,
      min_stock_level: productData.minStockLevel
    }
  );
  
  if (response.success) {
    return response.data;
  } else {
    throw new Error(response.message);
  }
}
```

### PUT Request (Update Data)

```javascript
// Update product
async function updateProduct(productId, productData) {
  const response = await makeAuthenticatedRequest(
    `/products/${productId}`,
    'PUT',
    productData
  );
  
  return response.data;
}
```

### PATCH Request (Partial Update)

```javascript
// Toggle user active status
async function toggleUserStatus(userId) {
  const response = await makeAuthenticatedRequest(
    `/users/${userId}/toggle-active`,
    'PATCH'
  );
  
  return response.data;
}
```

### DELETE Request

```javascript
// Delete user
async function deleteUser(userId) {
  const response = await makeAuthenticatedRequest(
    `/users/${userId}`,
    'DELETE'
  );
  
  if (response.success) {
    return true;
  } else {
    throw new Error(response.message);
  }
}
```

---

## Response Handling

### Success Response

All successful responses follow this format:

```json
{
  "success": true,
  "message": "Operation successful",
  "data": {
    // Response data here
  }
}
```

**JavaScript:**
```javascript
if (response.success) {
  console.log('Success:', response.data);
} else {
  console.error('Error:', response.message);
}
```

### Paginated Response

When fetching lists:

```json
{
  "success": true,
  "data": {
    "current_page": 1,
    "data": [...],
    "total": 100,
    "per_page": 15,
    "last_page": 7,
    "from": 1,
    "to": 15
  }
}
```

**JavaScript:**
```javascript
async function displayProducts(page = 1) {
  const response = await makeAuthenticatedRequest(`/products?page=${page}`);
  
  const products = response.data.data;
  const totalPages = response.data.last_page;
  
  products.forEach(product => {
    console.log(product.name, product.price);
  });
  
  // Render pagination
  renderPagination(totalPages, page);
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

**JavaScript:**
```javascript
async function safeApiCall(endpoint, method = 'GET', body = null) {
  try {
    const response = await makeAuthenticatedRequest(endpoint, method, body);
    
    if (!response.success) {
      console.error('API Error:', response.message);
      showNotification(response.message, 'error');
      return null;
    }
    
    return response.data;
  } catch (error) {
    console.error('Network Error:', error);
    showNotification('Network error. Please try again.', 'error');
    return null;
  }
}
```

---

## Common API Endpoints

### Authentication

```javascript
// Register
POST /auth/register
{
  name: "John Doe",
  email: "john@example.com",
  password: "SecurePass123",
  password_confirmation: "SecurePass123",
  role: "customer"
}

// Login
POST /auth/login
{
  email: "admin@example.com",
  password: "password123"
}

// Get current user
GET /auth/me

// Logout
POST /auth/logout

// Refresh token
POST /auth/refresh-token
```

### Products

```javascript
// Get products
GET /products?page=1&per_page=15

// Get single product
GET /products/1

// Create product
POST /products
{
  name: "Tomato",
  sku: "PROD-001",
  category_id: 1,
  vendor_id: 1,
  price: 50,
  stock_quantity: 100,
  min_stock_level: 20
}

// Update product
PUT /products/1
{ updated fields }

// Get low stock products
GET /products/low-stock

// Search products
GET /products/search?query=tomato
```

### Checklists

```javascript
// Get checklists
GET /checklists

// Create checklist
POST /checklists
{
  checklist_date: "2026-04-28",
  notes: "Daily check",
  items: [
    { product_id: 1, required_quantity: 100 },
    { product_id: 2, required_quantity: 150 }
  ]
}

// Get checklist with items
GET /checklists/1

// Update checklist item
PATCH /checklists/items/1
{
  availability_status: "available",
  actual_quantity: 95,
  remarks: "Some damaged"
}

// Get checklist stats
GET /checklists/1/stats

// Complete checklist
POST /checklists/1/complete
```

### Invoices

```javascript
// Get invoices
GET /invoices

// Generate from checklist
POST /invoices/generate-from-checklist
{
  checklist_id: 1,
  customer_id: 4,
  tax_amount: 100,
  discount_amount: 50
}

// Get unpaid invoices
GET /invoices/unpaid

// Issue invoice
POST /invoices/1/issue

// Cancel invoice
POST /invoices/1/cancel
```

### Payments

```javascript
// Record payment
POST /payments
{
  invoice_id: 1,
  amount: 2500,
  payment_method: "cash",
  transaction_id: null
}

// Complete payment
POST /payments/1/complete

// Get payments for invoice
GET /payments/invoice/1
```

### Reports

```javascript
// Sales report
GET /reports/sales?period=month

// Stock report
GET /reports/stock

// Delivery performance
GET /reports/delivery-performance?period=week

// User activity
GET /reports/user-activity?period=month

// Financial summary
GET /reports/financial?period=month
```

---

## Framework-Specific Examples

### React

```javascript
import axios from 'axios';

const API_URL = 'http://localhost:8000/api/v1';

const apiClient = axios.create({
  baseURL: API_URL,
  headers: {
    'Content-Type': 'application/json'
  }
});

// Add token to all requests
apiClient.interceptors.request.use((config) => {
  const token = localStorage.getItem('api_token');
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }
  return config;
});

// Handle token expiration
apiClient.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response?.status === 401) {
      localStorage.removeItem('api_token');
      window.location.href = '/login';
    }
    return Promise.reject(error);
  }
);

export default apiClient;
```

**Using in React component:**
```jsx
import { useState, useEffect } from 'react';
import apiClient from './api';

function ProductsList() {
  const [products, setProducts] = useState([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    const fetchProducts = async () => {
      try {
        const response = await apiClient.get('/products');
        setProducts(response.data.data.data);
      } catch (error) {
        console.error('Failed to fetch products:', error);
      } finally {
        setLoading(false);
      }
    };

    fetchProducts();
  }, []);

  if (loading) return <div>Loading...</div>;

  return (
    <div>
      {products.map((product) => (
        <div key={product.id}>
          <h3>{product.name}</h3>
          <p>Price: ${product.price}</p>
          <p>Stock: {product.stock_quantity}</p>
        </div>
      ))}
    </div>
  );
}

export default ProductsList;
```

### Vue.js

```javascript
// api.js
import axios from 'axios';

const API_URL = 'http://localhost:8000/api/v1';

const apiClient = axios.create({
  baseURL: API_URL
});

apiClient.interceptors.request.use((config) => {
  const token = localStorage.getItem('api_token');
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }
  return config;
});

export default apiClient;
```

**Using in Vue component:**
```vue
<template>
  <div>
    <h1>Products</h1>
    <div v-if="loading">Loading...</div>
    <div v-else>
      <div v-for="product in products" :key="product.id" class="product-card">
        <h3>{{ product.name }}</h3>
        <p>Price: ${{ product.price }}</p>
        <p>Stock: {{ product.stock_quantity }}</p>
      </div>
    </div>
  </div>
</template>

<script>
import apiClient from '@/api';

export default {
  name: 'ProductsList',
  data() {
    return {
      products: [],
      loading: true
    };
  },
  mounted() {
    this.fetchProducts();
  },
  methods: {
    async fetchProducts() {
      try {
        const response = await apiClient.get('/products');
        this.products = response.data.data.data;
      } catch (error) {
        console.error('Failed to fetch products:', error);
      } finally {
        this.loading = false;
      }
    }
  }
};
</script>
```

### Angular

```typescript
// api.service.ts
import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';

@Injectable({
  providedIn: 'root'
})
export class ApiService {
  private apiUrl = 'http://localhost:8000/api/v1';

  constructor(private http: HttpClient) { }

  login(email: string, password: string): Observable<any> {
    return this.http.post(`${this.apiUrl}/auth/login`, {
      email,
      password
    });
  }

  getProducts(): Observable<any> {
    return this.http.get(`${this.apiUrl}/products`);
  }

  getProduct(id: number): Observable<any> {
    return this.http.get(`${this.apiUrl}/products/${id}`);
  }

  createProduct(product: any): Observable<any> {
    return this.http.post(`${this.apiUrl}/products`, product);
  }
}
```

```typescript
// products.component.ts
import { Component, OnInit } from '@angular/core';
import { ApiService } from '@app/services/api.service';

@Component({
  selector: 'app-products',
  templateUrl: './products.component.html'
})
export class ProductsComponent implements OnInit {
  products: any[] = [];
  loading = true;

  constructor(private apiService: ApiService) { }

  ngOnInit(): void {
    this.loadProducts();
  }

  loadProducts(): void {
    this.apiService.getProducts().subscribe({
      next: (response) => {
        this.products = response.data.data;
        this.loading = false;
      },
      error: (error) => {
        console.error('Failed to load products:', error);
        this.loading = false;
      }
    });
  }
}
```

---

## Error Handling Best Practices

### Create Error Handler

```javascript
class ApiError extends Error {
  constructor(message, status, details) {
    super(message);
    this.status = status;
    this.details = details;
  }
}

async function handleApiError(response) {
  if (!response.success) {
    throw new ApiError(
      response.message,
      response.status || 400,
      response.error
    );
  }
  return response;
}
```

### Use Try-Catch

```javascript
async function createProduct(data) {
  try {
    const response = await makeAuthenticatedRequest('/products', 'POST', data);
    return handleApiError(response);
  } catch (error) {
    if (error instanceof ApiError) {
      showNotification(`Error (${error.status}): ${error.message}`, 'error');
    } else {
      showNotification('An unexpected error occurred', 'error');
    }
    console.error('Error:', error);
    throw error;
  }
}
```

---

## Validation Errors

When validation fails, the API returns:

```json
{
  "success": false,
  "message": "Validation failed",
  "error": "The email field is required"
}
```

**Handle validation:**
```javascript
async function registerUser(formData) {
  try {
    const response = await fetch('http://localhost:8000/api/v1/auth/register', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(formData)
    });

    const data = await response.json();

    if (!data.success) {
      // Display validation error
      displayValidationError(data.error);
      return false;
    }

    localStorage.setItem('api_token', data.data.token);
    return true;
  } catch (error) {
    console.error('Registration failed:', error);
    return false;
  }
}
```

---

## Filtering and Search

### Query Parameters

```javascript
// Filter products by category
GET /products?category_id=1

// Search products
GET /products/search?query=tomato

// Filter users by role
GET /users?role=admin

// Filter with pagination
GET /products?page=2&per_page=20

// Filter invoices by status
GET /invoices?payment_status=unpaid
```

**JavaScript:**
```javascript
async function searchProducts(searchTerm) {
  const url = new URL('http://localhost:8000/api/v1/products/search');
  url.searchParams.append('query', searchTerm);

  const response = await makeAuthenticatedRequest(url.pathname + url.search);
  return response.data;
}
```

---

## Rate Limiting

The API may implement rate limiting. Watch for:

```
429 Too Many Requests
```

Handle gracefully:
```javascript
async function makeRequestWithRetry(endpoint, options, retries = 3) {
  for (let i = 0; i < retries; i++) {
    try {
      const response = await fetch(endpoint, options);
      
      if (response.status === 429) {
        // Wait before retrying
        await new Promise(r => setTimeout(r, 1000 * (i + 1)));
        continue;
      }

      return await response.json();
    } catch (error) {
      if (i === retries - 1) throw error;
    }
  }
}
```

---

## Testing

### Using Postman

1. Download [Postman](https://www.postman.com)
2. Create new request to `http://localhost:8000/api/v1/auth/login`
3. Add body: `{"email":"admin@example.com","password":"password123"}`
4. Copy token from response
5. Add header: `Authorization: Bearer {token}`
6. Make authenticated requests

### Using cURL

```bash
# Login
curl -X POST http://localhost:8000/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@example.com","password":"password123"}'

# Use returned token
TOKEN="your_token_here"

# Get products
curl -H "Authorization: Bearer $TOKEN" \
  http://localhost:8000/api/v1/products
```

---

## Security Best Practices

1. **Always use HTTPS in production**
   ```javascript
   // ✓ Good
   const API_URL = 'https://api.yourdomain.com/api/v1';
   
   // ✗ Bad
   const API_URL = 'http://api.yourdomain.com/api/v1';
   ```

2. **Store tokens securely**
   ```javascript
   // Use httpOnly cookies (more secure)
   // or localStorage if necessary
   localStorage.setItem('api_token', token);
   ```

3. **Validate on both sides**
   - Backend validates input
   - Frontend shows errors to user

4. **Don't expose sensitive data**
   ```javascript
   // ✗ Bad
   console.log('Token:', token);
   
   // ✓ Good
   console.log('Login successful');
   ```

5. **Use CORS properly**
   - Configure allowed origins on backend
   - Frontend should only call your API

---

## Troubleshooting

### 404 Not Found
- Check endpoint URL is correct
- Verify API base URL
- Ensure server is running

### 401 Unauthorized
- Token may be expired
- Call `/auth/refresh-token`
- Re-login if refresh fails

### 403 Forbidden
- User role doesn't have permission
- Check user role and permissions

### 422 Unprocessable Entity
- Validation error
- Check required fields
- Review error message

### 500 Server Error
- Check server logs
- Restart server
- Contact backend team

---

## Environment Variables

**Frontend .env file:**
```
REACT_APP_API_URL=http://localhost:8000/api/v1
REACT_APP_APP_NAME=Daily Bazar
```

**Usage:**
```javascript
const API_URL = process.env.REACT_APP_API_URL;
```

For production:
```
REACT_APP_API_URL=https://api.dailybazar.com/api/v1
```

---

## Useful Libraries

### HTTP Clients
- **Axios** - Promise-based HTTP client
- **Fetch API** - Native browser API
- **Apollo Client** - GraphQL (if using GraphQL)

### State Management
- **Redux** - Complex state
- **Zustand** - Simple state
- **Pinia** - Vue state management

### UI Libraries
- **Material-UI** - React components
- **Bootstrap** - CSS framework
- **Ant Design** - Enterprise UI

---

## Support & Documentation

- **API Reference**: See `API_REFERENCE.md`
- **Setup Guide**: See `SETUP_GUIDE.md`
- **Report Issues**: Contact backend team
- **API Status**: Check `/up` endpoint

---

**Last Updated**: April 28, 2026  
**Version**: 1.0.0
