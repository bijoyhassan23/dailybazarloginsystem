// ==========================================
// Main Application Logic
// ==========================================

let currentUser = null;
let eventListenersInitialized = false;

document.addEventListener('DOMContentLoaded', function() {
    // Only run on dashboard page
    if (document.getElementById('userInfo')) {
        initDashboard();
    }
});

async function initDashboard() {
    // Check if user is logged in
    if (!api.getToken()) {
        window.location.href = '/';
        return;
    }

    // Load user data
    await loadUserData();

    // Setup event listeners (only once)
    if (!eventListenersInitialized) {
        setupEventListeners();
        eventListenersInitialized = true;
    }

    // Load initial page
    loadPage('dashboard');
}

async function loadUserData() {
    try {
        const response = await api.me();
        
        if (response.success) {
            currentUser = response.data;
            updateUserInfo();
        } else {
            // Token invalid, redirect to login
            api.removeToken();
            window.location.href = '/';
        }
    } catch (error) {
        console.error('Error loading user data:', error);
        api.removeToken();
        window.location.href = '/';
    }
}

function updateUserInfo() {
    const userInfo = document.getElementById('userInfo');
    if (userInfo && currentUser) {
        userInfo.innerHTML = `
            <p class="user-name">${currentUser.name}</p>
            <p class="user-role">${currentUser.role.charAt(0).toUpperCase() + currentUser.role.slice(1)}</p>
        `;
    }
}

function setupEventListeners() {
    // Use event delegation for navigation links
    const navContainer = document.querySelector('.sidebar-nav');
    if (navContainer) {
        navContainer.addEventListener('click', (e) => {
            if (e.target.classList.contains('nav-link')) {
                e.preventDefault();
                const page = e.target.getAttribute('data-page');
                setActivePage(page);
                loadPage(page);
            }
        });
    }

    // Sidebar toggle
    const sidebarToggle = document.getElementById('sidebarToggle');
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', () => {
            document.querySelector('.sidebar').classList.toggle('active');
        });
    }

    // Logout
    const logoutBtn = document.getElementById('logoutBtn');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', logout);
    }

    // Refresh button
    const refreshBtn = document.getElementById('refreshBtn');
    if (refreshBtn) {
        refreshBtn.addEventListener('click', () => {
            const activePage = document.querySelector('.nav-link.active').getAttribute('data-page');
            loadPage(activePage);
        });
    }
}

function setActivePage(page) {
    document.querySelectorAll('.nav-link').forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('data-page') === page) {
            link.classList.add('active');
        }
    });
}

async function logout() {
    try {
        await api.logout();
    } catch (error) {
        console.error('Logout error:', error);
    }
    
    api.removeToken();
    localStorage.removeItem('user');
    window.location.href = '/';
}
