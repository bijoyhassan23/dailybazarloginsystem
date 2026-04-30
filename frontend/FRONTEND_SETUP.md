# Daily Bazar Frontend - Vanilla JavaScript Implementation

## Overview

A complete, production-ready frontend application built with vanilla HTML5, CSS3, and JavaScript for the Daily Bazar SaaS system. No frameworks or libraries required - everything is implemented from scratch using modern web standards.

## Features

✅ **Authentication Flow**
- Login/Register pages with form validation
- JWT token storage in localStorage
- Automatic redirect for unauthenticated users
- Logout functionality with token cleanup

✅ **Dashboard System**
- Navigation sidebar with role-based link visibility
- Main content area with dynamic page loading
- User info display in sidebar
- Responsive design for desktop and mobile

✅ **Complete CRUD Pages**
- **Products**: Create, read, update, delete products with search and stock management
- **Invoices**: Generate from checklists, issue, cancel, record payments with status filtering
- **Checklists**: Create daily checklists, manage items, mark complete with statistics
- **Deliveries**: Track deliveries, update status, assign to employees
- **Users**: Create users, update roles, toggle active status (admin only)
- **Reports**: Sales, stock, delivery performance, user activity, financial analytics

✅ **Rich UI Components**
- Modal dialogs for forms and confirmations
- Toast notifications with auto-hide
- Status badges with color coding
- Loading spinners and empty states
- Pagination controls
- Responsive tables with horizontal scroll
- Forms with multiple input types (text, email, number, select, textarea)
- Grid layouts (2, 3, 4 columns)

✅ **Advanced Features**
- Dynamic form generation from field definitions
- Debounced search functionality
- Format utilities (currency, dates, numbers)
- Error handling and user feedback
- Currency formatting with locale support
- Responsive design with mobile breakpoints

## Project Structure

```
public/
├── index.html              # Login page
├── dashboard.html          # Main app shell with sidebar
├── css/
│   └── styles.css         # Complete styling system (800+ lines)
├── js/
│   ├── api.js             # API client with 50+ methods
│   ├── auth.js            # Authentication module
│   ├── ui.js              # UI utilities (25+ functions)
│   └── app.js             # Main app initialization
└── pages/
    ├── dashboard.html     # Overview with statistics
    ├── products.html      # Product management
    ├── checklists.html    # Daily checklist management
    ├── invoices.html      # Invoice management
    ├── deliveries.html    # Delivery tracking
    ├── reports.html       # Analytics and reporting
    └── users.html         # User management
```

## Getting Started

### 1. Backend Setup

Ensure your Laravel backend is running:

```bash
cd /Users/saifuddinbijoy/Code/dailybagar
php artisan serve
```

The backend will run on `http://localhost:8000`

### 2. Serve Frontend Files

Use any static file server. Examples:

**Using PHP built-in server:**
```bash
cd public
php -S localhost:3000
```

**Using Python:**
```bash
cd public
python3 -m http.server 3000
```

**Using Node/npm http-server:**
```bash
npm install -g http-server
cd public
http-server -p 3000
```

### 3. Access the Application

Open your browser and navigate to:
```
http://localhost:3000
```

### 4. Login

Use test credentials from the database seeder:
- **Admin**: admin@example.com / password
- **Employee**: employee@example.com / password
- **Vendor**: vendor@example.com / password
- **Customer**: customer@example.com / password

**Note**: Replace `password` with the actual seeded password if different.

## Configuration

### API Configuration

Edit `public/js/api.js` to change the API base URL:

```javascript
const API_CONFIG = {
    baseURL: 'http://localhost:8000/api/v1'
};
```

## File Descriptions

### index.html - Login Page
- Email and password input fields
- Form validation and error messages
- Demo credentials display
- Redirects to dashboard on successful login
- Session and localStorage documentation

### dashboard.html - Main Application Shell
- Responsive sidebar navigation
- Top bar with refresh and user info
- Modal system for dialogs
- Script loading for all JS modules
- Content area for dynamic page loading

### css/styles.css - Styling System
Includes:
- CSS custom properties for colors and spacing
- Global styles and typography
- Button styles (primary, secondary, danger, success, warning)
- Form styling with focus states
- Table styling with hover effects
- Card layouts and grid systems
- Modal styling with backdrop
- Badge styles for statuses
- Responsive breakpoints at 768px and 480px
- Animations and transitions
- Loading spinner animation

### js/api.js - API Client
50+ methods organized by resource:
- **Auth**: login, register, logout, me, refreshToken, requestPasswordReset
- **Products**: CRUD operations, low-stock filter, search
- **Categories**: CRUD operations
- **Vendors**: CRUD operations
- **Users**: CRUD operations, toggle active status
- **Checklists**: CRUD, item management, statistics
- **Deliveries**: CRUD, status updates, pending filter
- **Invoices**: CRUD, generate from checklist, issue, cancel, payment filter
- **Payments**: Record, complete, get by invoice
- **Reports**: 5 report types with period filtering

**Key Features**:
- Automatic token inclusion in headers
- Error handling with 401 response
- JSON request/response handling
- Consistent error messages

### js/auth.js - Authentication Module
Handles:
- Login form initialization
- Token and user data storage in localStorage
- Message display with auto-hide
- Logout with token cleanup
- Redirect to login on unauthenticated access

### js/ui.js - UI Utilities (25+ Functions)
- **Modal**: showModal(), hideModal()
- **Notifications**: showNotification()
- **Formatters**: formatCurrency(), formatDate(), formatDateTime(), formatNumber()
- **Table Helpers**: createTableRow()
- **Components**: createBadge(), createButton(), createFormInput()
- **Page Loading**: loadPage()
- **Status Badges**: getStatusBadge()
- **Utilities**: debounce(), formDataToObject(), getCurrentUser(), hasRole(), hasAnyRole()
- **Empty States**: showEmptyState(), showLoading()
- **Pagination**: createPaginationControls()

### js/app.js - Main Application Logic
Initializes:
- User authentication check
- User data loading and display
- Navigation event listeners
- Page loading on nav click
- Sidebar toggle functionality
- Refresh button
- Logout functionality

### pages/ - Page Templates

Each page template is a complete, self-contained HTML snippet with inline JavaScript that:
- Loads data from API on initialization
- Displays data in appropriate format
- Handles CRUD operations
- Includes modals for forms
- Shows loading and empty states
- Handles pagination
- Shows proper status badges

#### dashboard.html
Displays:
- 4 stat cards (products, users, invoices, deliveries)
- Recent products table
- Recent invoices table
- Auto-loads data on initialization

#### products.html
Features:
- Product listing with pagination
- Search functionality with debounce
- Add product modal
- Edit product modal
- Delete confirmation
- Status badges
- Low stock indicators

#### invoices.html
Features:
- Invoice listing with pagination
- Filter by payment status
- View invoice details in modal
- Record payment form
- Issue invoice action
- Cancel invoice action
- Currency formatting

#### checklists.html
Features:
- Daily checklist listing
- Create checklist modal
- View checklist details with items
- Mark complete action
- Status display
- Item count display

#### deliveries.html
Features:
- Delivery listing with pagination
- Filter by status (pending, in_transit, delivered)
- View delivery details
- Update status (pending → transit → delivered)
- Assignment tracking

#### reports.html
Features:
- Period selection (month, quarter, year)
- Sales report with total and average
- Stock report with low/out of stock counts
- Delivery performance metrics
- Financial summary with revenue and outstanding
- User activity log
- Auto-loading for all reports

#### users.html
Features:
- User listing with pagination
- Filter by role
- Create user modal
- Edit user modal
- Toggle active status (admin only)
- Delete user (admin only)
- Last login tracking
- Role badges

## Usage Examples

### Login
1. Navigate to `http://localhost:3000`
2. Enter email and password
3. Click "Login" button
4. Token automatically stored in localStorage
5. Redirected to dashboard

### Adding a Product
1. Navigate to Products page
2. Click "+ Add Product" button
3. Fill in product details
4. Click "Save Product"
5. Product appears in table

### Recording Payment
1. Navigate to Invoices page
2. Find unpaid invoice
3. Click "View" button
4. Click "Record Payment" button
5. Enter amount and payment method
6. Click "Record Payment"
7. Payment status updates

### Filtering Invoices
1. Navigate to Invoices page
2. Select filter status from dropdown
3. Table automatically updates with filtered invoices
4. Reset filter with "All Statuses" option

## API Integration

All API calls use the fetch API with proper error handling:

```javascript
// Example: Get products
const response = await api.getProducts(page, per_page, filters);
if (response.success) {
    // Handle success
} else {
    // Handle error
}
```

Responses follow consistent format:
```javascript
{
    success: true,
    data: { ... },
    message: "Success message"
}
```

## Authentication Flow

1. **Initial Load**: Check for `api_token` in localStorage
2. **No Token**: Redirect to login page (`/`)
3. **Login**: POST to `/auth/login` with credentials
4. **Token Received**: Store in localStorage
5. **API Requests**: Include token in `Authorization: Bearer {token}` header
6. **Token Expired**: 401 response clears token and redirects to login
7. **Logout**: Clear token and user data, redirect to login

## Error Handling

All functions include try-catch blocks:
- API errors show toast notifications
- Modal errors prevent action
- Console logging for debugging
- User-friendly error messages

## Responsive Design

### Desktop (1200px+)
- Full sidebar always visible
- 2-4 column grids
- Full-width tables

### Tablet (768px - 1199px)
- Sidebar toggles with button
- 2-3 column grids
- Horizontal scroll for tables

### Mobile (< 768px)
- Collapsed sidebar
- 1 column layout
- Stacked forms
- Touch-friendly buttons

## Browser Support

- Chrome/Edge 90+
- Firefox 88+
- Safari 14+
- Mobile browsers (iOS Safari, Chrome Mobile)

Requires:
- ES6+ JavaScript support
- Fetch API
- localStorage
- CSS Grid & Flexbox
- CSS Custom Properties

## Development Tips

### Adding a New Page

1. Create `pages/pagename.html` with template content
2. Add navigation link in `dashboard.html`
3. Add data-page attribute matching page name
4. Create `initPagename()` function in page template
5. Function automatically called by `loadPage()`

### Adding API Method

1. Add method to `ApiClient` class in `api.js`
2. Follow existing method pattern
3. Use `request()` method for consistency
4. Return response object with success flag

### Customizing Styles

1. Edit `css/styles.css`
2. Use CSS custom properties for colors
3. Keep mobile-first approach
4. Test at responsive breakpoints

### Debugging

1. Open browser console (F12)
2. Check localStorage: `localStorage.user`, `localStorage.api_token`
3. Check API responses in Network tab
4. Add console.log() for debugging
5. Check for API errors in console

## Troubleshooting

### "Cannot GET /" Error
- Ensure backend is running on `http://localhost:8000`
- Verify API base URL in `api.js`
- Check browser console for CORS errors

### Login Fails
- Check backend database seeding
- Verify credentials in `DatabaseSeeder.php`
- Check API response in Network tab
- Ensure backend /auth/login endpoint working

### Pages Don't Load
- Verify page template file exists in `pages/` directory
- Check browser console for errors
- Ensure init function name matches convention
- Check API endpoint in page template

### Forms Not Submitting
- Check browser console for validation errors
- Verify all required fields have values
- Check API response in Network tab
- Ensure user has permission for action

## Production Deployment

### Build Steps
No build process needed - files are ready to deploy!

1. Copy `public/` directory contents
2. Upload to web server
3. Configure web server to serve static files
4. Update API_CONFIG.baseURL in `api.js` to production URL
5. Ensure backend is running on production

### Server Configuration

**Apache (.htaccess)**
```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^ index.html [QSA,L]
</IfModule>
```

**Nginx (nginx.conf)**
```nginx
location / {
    try_files $uri $uri/ =404;
}
```

## Performance Optimization

Already implemented:
- Debounced search (500ms delay)
- Pagination (15 items per page)
- Lazy loading of pages
- Minimal CSS (~20KB)
- No external CDN dependencies
- Efficient DOM manipulation

## Security Considerations

✅ Implemented:
- Token-based authentication
- localStorage for client-side storage
- CORS-enabled API requests
- Automatic logout on 401
- Server-side authorization (via policies)
- Input validation in forms

⚠️ Notes:
- Never store sensitive data in localStorage in production
- Use HTTPS in production
- Implement CSRF protection at server
- Sanitize user input server-side
- Use secure cookies for tokens in production

## License

This frontend is part of the Daily Bazar project and follows the same license as the backend.

## Support

For issues or questions:
1. Check browser console for errors
2. Review API responses in Network tab
3. Verify backend is running
4. Check API documentation
5. Review code comments in files
