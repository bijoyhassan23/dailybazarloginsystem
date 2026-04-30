// ==========================================
// API Configuration & Utilities
// ==========================================

const API_CONFIG = {
    baseURL: 'http://localhost:8000/api/v1',
    timeout: 10000
};

class ApiClient {
    constructor(baseURL) {
        this.baseURL = baseURL;
    }

    getToken() {
        return localStorage.getItem('api_token');
    }

    setToken(token) {
        localStorage.setItem('api_token', token);
    }

    removeToken() {
        localStorage.removeItem('api_token');
    }

    getHeaders(includeAuth = true) {
        const headers = {
            'Content-Type': 'application/json',
        };

        if (includeAuth && this.getToken()) {
            headers['Authorization'] = `Bearer ${this.getToken()}`;
        }

        return headers;
    }

    async request(endpoint, options = {}) {
        const url = `${this.baseURL}${endpoint}`;
        const config = {
            method: options.method || 'GET',
            headers: this.getHeaders(options.auth !== false),
            ...options
        };

        if (options.body && typeof options.body === 'object') {
            config.body = JSON.stringify(options.body);
        }

        try {
            const response = await fetch(url, config);
            const data = await response.json();

            // Handle 401 Unauthorized
            if (response.status === 401) {
                this.removeToken();
                window.location.href = '/';
                throw new Error('Unauthorized. Please login again.');
            }

            return data;
        } catch (error) {
            console.error('API Error:', error);
            throw error;
        }
    }

    // ==========================================
    // Authentication Methods
    // ==========================================

    login(email, password) {
        return this.request('/auth/login', {
            method: 'POST',
            body: { email, password },
            auth: false
        });
    }

    register(data) {
        return this.request('/auth/register', {
            method: 'POST',
            body: data,
            auth: false
        });
    }

    logout() {
        return this.request('/auth/logout', {
            method: 'POST'
        });
    }

    me() {
        return this.request('/auth/me');
    }

    // ==========================================
    // Products
    // ==========================================

    getProducts(page = 1, perPage = 15, filters = {}) {
        let query = `?page=${page}&per_page=${perPage}`;
        if (filters.category_id) query += `&category_id=${filters.category_id}`;
        if (filters.vendor_id) query += `&vendor_id=${filters.vendor_id}`;
        if (filters.search) query += `&search=${filters.search}`;
        
        return this.request(`/products${query}`);
    }

    getProduct(id) {
        return this.request(`/products/${id}`);
    }

    createProduct(data) {
        return this.request('/products', {
            method: 'POST',
            body: data
        });
    }

    updateProduct(id, data) {
        return this.request(`/products/${id}`, {
            method: 'PUT',
            body: data
        });
    }

    deleteProduct(id) {
        return this.request(`/products/${id}`, {
            method: 'DELETE'
        });
    }

    getLowStockProducts() {
        return this.request('/products/low-stock');
    }

    // ==========================================
    // Categories
    // ==========================================

    getCategories() {
        return this.request('/categories');
    }

    getCategory(id) {
        return this.request(`/categories/${id}`);
    }

    createCategory(data) {
        return this.request('/categories', {
            method: 'POST',
            body: data
        });
    }

    updateCategory(id, data) {
        return this.request(`/categories/${id}`, {
            method: 'PUT',
            body: data
        });
    }

    // ==========================================
    // Vendors
    // ==========================================

    getVendors() {
        return this.request('/vendors');
    }

    getVendor(id) {
        return this.request(`/vendors/${id}`);
    }

    createVendor(data) {
        return this.request('/vendors', {
            method: 'POST',
            body: data
        });
    }

    updateVendor(id, data) {
        return this.request(`/vendors/${id}`, {
            method: 'PUT',
            body: data
        });
    }

    // ==========================================
    // Users
    // ==========================================

    getUsers(page = 1, filters = {}) {
        let query = `?page=${page}`;
        if (filters.role) query += `&role=${filters.role}`;
        if (filters.active !== undefined) query += `&active=${filters.active}`;
        
        return this.request(`/users${query}`);
    }

    getUser(id) {
        return this.request(`/users/${id}`);
    }

    createUser(data) {
        return this.request('/users', {
            method: 'POST',
            body: data
        });
    }

    updateUser(id, data) {
        return this.request(`/users/${id}`, {
            method: 'PUT',
            body: data
        });
    }

    deleteUser(id) {
        return this.request(`/users/${id}`, {
            method: 'DELETE'
        });
    }

    toggleUserStatus(id) {
        return this.request(`/users/${id}/toggle-active`, {
            method: 'PATCH'
        });
    }

    // ==========================================
    // Checklists
    // ==========================================

    getChecklists(page = 1) {
        return this.request(`/checklists?page=${page}`);
    }

    getChecklist(id) {
        return this.request(`/checklists/${id}`);
    }

    createChecklist(data) {
        return this.request('/checklists', {
            method: 'POST',
            body: data
        });
    }

    updateChecklist(id, data) {
        return this.request(`/checklists/${id}`, {
            method: 'PATCH',
            body: data
        });
    }

    completeChecklist(id) {
        return this.request(`/checklists/${id}/complete`, {
            method: 'POST'
        });
    }

    getChecklistStats(id) {
        return this.request(`/checklists/${id}/stats`);
    }

    updateChecklistItem(itemId, data) {
        return this.request(`/checklists/items/${itemId}`, {
            method: 'PATCH',
            body: data
        });
    }

    // ==========================================
    // Deliveries
    // ==========================================

    getDeliveries(page = 1, filters = {}) {
        let query = `?page=${page}`;
        if (filters.status) query += `&status=${filters.status}`;
        if (filters.employee_id) query += `&employee_id=${filters.employee_id}`;
        
        return this.request(`/deliveries${query}`);
    }

    getDelivery(id) {
        return this.request(`/deliveries/${id}`);
    }

    createDelivery(data) {
        return this.request('/deliveries', {
            method: 'POST',
            body: data
        });
    }

    updateDeliveryStatus(id, status) {
        return this.request(`/deliveries/${id}/status`, {
            method: 'PATCH',
            body: { status }
        });
    }

    getPendingDeliveries() {
        return this.request('/deliveries/pending');
    }

    // ==========================================
    // Invoices
    // ==========================================

    getInvoices(page = 1, filters = {}) {
        let query = `?page=${page}`;
        if (filters.payment_status) query += `&payment_status=${filters.payment_status}`;
        if (filters.invoice_status) query += `&invoice_status=${filters.invoice_status}`;
        
        return this.request(`/invoices${query}`);
    }

    getInvoice(id) {
        return this.request(`/invoices/${id}`);
    }

    generateInvoiceFromChecklist(data) {
        return this.request('/invoices/generate-from-checklist', {
            method: 'POST',
            body: data
        });
    }

    issueInvoice(id) {
        return this.request(`/invoices/${id}/issue`, {
            method: 'POST'
        });
    }

    cancelInvoice(id) {
        return this.request(`/invoices/${id}/cancel`, {
            method: 'POST'
        });
    }

    getUnpaidInvoices() {
        return this.request('/invoices/unpaid');
    }

    // ==========================================
    // Payments
    // ==========================================

    getPayments(page = 1) {
        return this.request(`/payments?page=${page}`);
    }

    recordPayment(data) {
        return this.request('/payments', {
            method: 'POST',
            body: data
        });
    }

    completePayment(id) {
        return this.request(`/payments/${id}/complete`, {
            method: 'POST'
        });
    }

    getInvoicePayments(invoiceId) {
        return this.request(`/payments/invoice/${invoiceId}`);
    }

    // ==========================================
    // Reports
    // ==========================================

    getSalesReport(period = 'month') {
        return this.request(`/reports/sales?period=${period}`);
    }

    getStockReport() {
        return this.request('/reports/stock');
    }

    getDeliveryPerformanceReport(period = 'month') {
        return this.request(`/reports/delivery-performance?period=${period}`);
    }

    getUserActivityReport(period = 'month') {
        return this.request(`/reports/user-activity?period=${period}`);
    }

    getFinancialReport(period = 'month') {
        return this.request(`/reports/financial?period=${period}`);
    }
}

// Create global API client instance
const api = new ApiClient(API_CONFIG.baseURL);
