function apiFetch(path, body = null, method = 'POST') {
    const headers = { 'Content-Type': 'application/json' };
    const options = { method, headers, credentials: 'include' };
    if (body !== null) {
        options.body = JSON.stringify(body);
    }

    return fetch(`/CCP/api${path}`, options)
        .then(response => response.json())
        .catch(() => ({ status: 'error', message: 'Network error' }));
}

function loginUser(event) {
    event.preventDefault();
    const email = document.getElementById('loginEmail').value.trim();
    const password = document.getElementById('loginPassword').value;
    if (!email || !password) {
        setFormMessage('loginMessage', 'Please fill in both fields');
        return;
    }

    apiFetch('/auth/login.php', { email, password })
        .then(response => {
            if (response.status === 'success') {
                window.location = 'dashboard.html';
            } else {
                setFormMessage('loginMessage', response.message);
            }
        });
}

function registerUser(event) {
    event.preventDefault();
    const name = document.getElementById('registerName').value.trim();
    const email = document.getElementById('registerEmail').value.trim();
    const password = document.getElementById('registerPassword').value;
    if (!name || !email || !password) {
        setFormMessage('registerMessage', 'Please complete all registration fields');
        return;
    }

    apiFetch('/auth/register.php', { name, email, password })
        .then(response => {
            if (response.status === 'success') {
                setFormMessage('registerMessage', 'Registration successful. Please log in.');
                document.getElementById('registerForm').reset();
            } else {
                setFormMessage('registerMessage', response.message);
            }
        });
}

function logoutUser() {
    apiFetch('/auth/logout.php', {}, 'POST')
        .then(() => {
            window.location = 'index.html';
        });
}

function checkSession() {
    return apiFetch('/auth/me.php', {}, 'POST')
        .then(response => {
            if (response.status === 'success' && response.data) {
                return response.data;
            }
            return Promise.reject();
        });
}

function setFormMessage(id, message) {
    const element = document.getElementById(id);
    if (!element) {
        return;
    }
    element.textContent = message;
}