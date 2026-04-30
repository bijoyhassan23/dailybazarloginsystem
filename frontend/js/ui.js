// ==========================================
// UI Utilities & Components
// ==========================================

// Show/Hide Modal
function showModal(title, content, footer = '') {
    const modal = document.getElementById('modal');
    const backdrop = document.getElementById('modalBackdrop');

    modal.innerHTML = `
        <div class="modal-header">
            <h2>${title}</h2>
            <button class="modal-close" onclick="hideModal()">✕</button>
        </div>
        <div class="modal-body">
            ${content}
        </div>
        ${footer ? `<div class="modal-footer">${footer}</div>` : ''}
    `;

    modal.classList.add('show');
    backdrop.classList.add('show');
}

function hideModal() {
    const modal = document.getElementById('modal');
    const backdrop = document.getElementById('modalBackdrop');
    modal.classList.remove('show');
    backdrop.classList.remove('show');
}

// Show Notification
function showNotification(message, type = 'info', duration = 3000) {
    const notification = document.createElement('div');
    notification.className = `alert-message ${type} show`;
    notification.textContent = message;
    notification.style.position = 'fixed';
    notification.style.top = '20px';
    notification.style.right = '20px';
    notification.style.zIndex = '2000';
    notification.style.maxWidth = '400px';

    document.body.appendChild(notification);

    setTimeout(() => {
        notification.remove();
    }, duration);
}

// Format Currency
function formatCurrency(amount) {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD'
    }).format(amount);
}

// Format Date
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    });
}

// Format DateTime
function formatDateTime(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

// Create Table Row
function createTableRow(item, columns) {
    const tr = document.createElement('tr');
    columns.forEach(column => {
        const td = document.createElement('td');
        if (typeof column === 'function') {
            td.innerHTML = column(item);
        } else {
            td.textContent = item[column];
        }
        tr.appendChild(td);
    });
    return tr;
}

// Create Badge
function createBadge(text, type = 'primary') {
    const span = document.createElement('span');
    span.className = `badge badge-${type}`;
    span.textContent = text;
    return span;
}

// Create Button
function createButton(text, className = 'btn-primary', onClick = null) {
    const btn = document.createElement('button');
    btn.className = `btn ${className}`;
    btn.textContent = text;
    if (onClick) btn.addEventListener('click', onClick);
    return btn;
}

// Load Page Template
async function loadPage(pageName) {
    const contentArea = document.getElementById('contentArea');
    const pageTitle = document.getElementById('pageTitle');

    // Update page title
    const titles = {
        'dashboard': 'Dashboard',
        'products': 'Products',
        'checklists': 'Daily Checklists',
        'invoices': 'Invoices',
        'deliveries': 'Deliveries',
        'reports': 'Reports',
        'users': 'Users'
    };

    pageTitle.textContent = titles[pageName] || 'Page';

    // Show loading
    contentArea.innerHTML = '<div class="loading"><div class="spinner"></div><p>Loading...</p></div>';

    try {
        const response = await fetch(`/pages/${pageName}.html`);
        if (!response.ok) throw new Error(`Page not found: ${pageName}`);
        const html = await response.text();
        
        // Create a temporary container to parse HTML
        const temp = document.createElement('div');
        temp.innerHTML = html;
        
        // Extract scripts and remove from HTML
        const scripts = temp.querySelectorAll('script');
        const htmlContent = temp.innerHTML;
        
        // Set content without scripts
        contentArea.innerHTML = htmlContent.replace(/<script\b[^<]*(?:(?!<\/script>)<[^<]*)*<\/script>/gi, '');

        // Execute scripts in order
        scripts.forEach(script => {
            const newScript = document.createElement('script');
            newScript.textContent = script.textContent;
            contentArea.appendChild(newScript);
        });

        // Call page-specific initialization if exists
        const initFuncName = `init${pageName.charAt(0).toUpperCase() + pageName.slice(1)}Page`;
        if (window[initFuncName]) {
            window[initFuncName]();
        }
    } catch (error) {
        console.error('Error loading page:', error);
        contentArea.innerHTML = `<div class="empty-state"><div class="empty-state-icon">❌</div><p>${error.message}</p></div>`;
    }
}

// Show Loading Spinner
function showLoading(element) {
    element.innerHTML = '<div class="loading"><div class="spinner"></div><p>Loading...</p></div>';
}

// Show Empty State
function showEmptyState(element, message = 'No data found', icon = '📭') {
    element.innerHTML = `<div class="empty-state"><div class="empty-state-icon">${icon}</div><p>${message}</p></div>`;
}

// Pagination Helper
function createPaginationControls(currentPage, lastPage, onPageChange) {
    const html = `
        <div class="pagination flex-between">
            <p>Page ${currentPage} of ${lastPage}</p>
            <div>
                <button class="btn btn-small ${currentPage === 1 ? 'hidden' : ''}" onclick="event.preventDefault(); ${onPageChange}(${currentPage - 1})">← Previous</button>
                <button class="btn btn-small ${currentPage === lastPage ? 'hidden' : ''}" onclick="event.preventDefault(); ${onPageChange}(${currentPage + 1})">Next →</button>
            </div>
        </div>
    `;
    return html;
}

// Format Status Badge
function getStatusBadge(status) {
    const statusMap = {
        'active': { text: 'Active', type: 'success' },
        'inactive': { text: 'Inactive', type: 'danger' },
        'pending': { text: 'Pending', type: 'warning' },
        'completed': { text: 'Completed', type: 'success' },
        'cancelled': { text: 'Cancelled', type: 'danger' },
        'draft': { text: 'Draft', type: 'info' },
        'issued': { text: 'Issued', type: 'primary' },
        'paid': { text: 'Paid', type: 'success' },
        'unpaid': { text: 'Unpaid', type: 'danger' },
        'partial': { text: 'Partially Paid', type: 'warning' },
        'in_transit': { text: 'In Transit', type: 'info' },
        'delivered': { text: 'Delivered', type: 'success' },
        'available': { text: 'Available', type: 'success' },
        'unavailable': { text: 'Unavailable', type: 'danger' }
    };

    const statusInfo = statusMap[status] || { text: status, type: 'secondary' };
    return `<span class="badge badge-${statusInfo.type}">${statusInfo.text}</span>`;
}

// Create Form Input
function createFormInput(name, label, type = 'text', value = '', required = false, options = {}) {
    return `
        <div class="form-group">
            <label for="${name}">${label}</label>
            ${type === 'textarea' ? `
                <textarea id="${name}" name="${name}" ${required ? 'required' : ''}>${value}</textarea>
            ` : type === 'select' ? `
                <select id="${name}" name="${name}" ${required ? 'required' : ''}>
                    <option value="">Select ${label}...</option>
                    ${options.choices ? options.choices.map(c => `<option value="${c.value}" ${c.value === value ? 'selected' : ''}>${c.label}</option>`).join('') : ''}
                </select>
            ` : `
                <input 
                    type="${type}" 
                    id="${name}" 
                    name="${name}" 
                    value="${value}" 
                    placeholder="${options.placeholder || ''}"
                    ${required ? 'required' : ''}
                    ${type === 'number' && options.min !== undefined ? `min="${options.min}"` : ''}
                    ${type === 'number' && options.max !== undefined ? `max="${options.max}"` : ''}
                />
            `}
        </div>
    `;
}

// Debounce Function
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Format Number with Commas
function formatNumber(num) {
    return new Intl.NumberFormat('en-US').format(num);
}

// Get User from LocalStorage
function getCurrentUser() {
    const userStr = localStorage.getItem('user');
    return userStr ? JSON.parse(userStr) : null;
}

// Check User Role
function hasRole(role) {
    const user = getCurrentUser();
    return user && user.role === role;
}

// Check Multiple Roles
function hasAnyRole(roles) {
    const user = getCurrentUser();
    return user && roles.includes(user.role);
}

// Convert FormData to Object
function formDataToObject(formData) {
    const obj = {};
    formData.forEach((value, key) => {
        obj[key] = value;
    });
    return obj;
}
