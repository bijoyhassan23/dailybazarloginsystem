// ==========================================
// Authentication Module
// ==========================================

document.addEventListener('DOMContentLoaded', function() {
    // Only run authentication logic on login page
    if (document.getElementById('loginForm')) {
        initLoginPage();
    }
});

function initLoginPage() {
    const loginForm = document.getElementById('loginForm');
    const authMessage = document.getElementById('authMessage');

    // Check if user is already logged in
    if (api.getToken()) {
        window.location.href = '/dashboard.html';
    }

    loginForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;
        const btnText = loginForm.querySelector('.btn-text');
        const btnLoader = loginForm.querySelector('.btn-loader');
        const submitBtn = loginForm.querySelector('button[type="submit"]');

        // Show loading state
        submitBtn.disabled = true;
        btnText.classList.add('hidden');
        btnLoader.classList.remove('hidden');

        try {
            const response = await api.login(email, password);

            if (response.success) {
                // Store token and user data
                api.setToken(response.data.token);
                localStorage.setItem('user', JSON.stringify(response.data.user));

                // Show success message
                showMessage(authMessage, 'Login successful! Redirecting...', 'success');

                // Redirect after short delay
                setTimeout(() => {
                    window.location.href = '/dashboard.html';
                }, 1000);
            } else {
                showMessage(authMessage, response.message || 'Login failed', 'error');
            }
        } catch (error) {
            showMessage(authMessage, error.message || 'An error occurred', 'error');
        } finally {
            // Hide loading state
            submitBtn.disabled = false;
            btnText.classList.remove('hidden');
            btnLoader.classList.add('hidden');
        }
    });
}

function showMessage(element, message, type = 'info') {
    element.textContent = message;
    element.className = `alert-message ${type}`;
    element.classList.add('show');

    // Auto hide after 5 seconds
    setTimeout(() => {
        element.classList.remove('show');
    }, 5000);
}

function logout() {
    // Clear stored data
    api.removeToken();
    localStorage.removeItem('user');

    // Redirect to login
    window.location.href = '/';
}
