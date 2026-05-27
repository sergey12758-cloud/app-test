// ==========================================
// Глобальні функції та утиліти
// ==========================================

const getToken = () => localStorage.getItem('token');
const setToken = (token) => localStorage.setItem('token', token);
const removeToken = () => localStorage.removeItem('token');

// Управління відображенням кнопок меню (гість / авторизований)
function updateAuthUI() {
    const token = getToken();
    const guestElements = document.querySelectorAll('.guest-only');
    const authElements = document.querySelectorAll('.auth-only');

    if (token) {
        guestElements.forEach(el => el.style.display = 'none');
        authElements.forEach(el => el.style.display = 'inline-block');
    } else {
        guestElements.forEach(el => el.style.display = 'inline-block');
        authElements.forEach(el => el.style.display = 'none');
    }
}

// Глобальна функція виходу з системи
window.logout = async function() {
    const token = getToken();
    if (token) {
        try {
            await fetch('/api/logout', {
                method: 'POST',
                headers: { 
                    'Authorization': 'Bearer ' + token, 
                    'Accept': 'application/json' 
                }
            });
        } catch (e) {
            console.error("Помилка логауту на сервері:", e);
        }
    }
    removeToken();
    window.location.href = '/login';
};

// ==========================================
// Ініціалізація сторінок
// ==========================================

document.addEventListener('DOMContentLoaded', () => {
    updateAuthUI();
    const currentPath = window.location.pathname;
    const token = getToken();

    // 1. ЗАХИСТ МАРШРУТІВ (Редиректи)
    if ((currentPath === '/login' || currentPath === '/register') && token) {
        window.location.href = '/profile';
        return;
    }
    if ((currentPath === '/profile' || currentPath === '/profile/edit') && !token) {
        window.location.href = '/login';
        return;
    }

    // 2. ЛОГІКА ВХОДУ (login.blade.php)
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = loginForm.querySelector('button[type="submit"]');
            btn.disabled = true;
            
            try {
                const res = await fetch('/api/login', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({
                        email: document.getElementById('email').value,
                        password: document.getElementById('password').value
                    })
                });
                const data = await res.json();

                if (res.ok) {
                    setToken(data.access_token);
                    window.location.href = '/profile';
                } else {
                    alert('Помилка входу: ' + (data.message || JSON.stringify(data.errors)));
                    btn.disabled = false;
                }
            } catch (err) {
                alert('Критична помилка з\'єднання з сервером.');
                btn.disabled = false;
            }
        });
    }

    // 3. ЛОГІКА РЕЄСТРАЦІЇ (register.blade.php)
    const regForm = document.getElementById('regForm');
    if (regForm) {
        regForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = regForm.querySelector('button[type="submit"]');
            btn.disabled = true;

            try {
                const res = await fetch('/api/register', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({
                        name: document.getElementById('name').value,
                        email: document.getElementById('email').value,
                        password: document.getElementById('password').value,
                        password_confirmation: document.getElementById('password_confirmation').value
                    })
                });
                const data = await res.json();

                if (res.ok) {
                    setToken(data.access_token);
                    window.location.href = '/profile';
                } else {
                    alert('Помилка реєстрації: ' + JSON.stringify(data.errors || data.message));
                    btn.disabled = false;
                }
            } catch (err) {
                alert('Критична помилка з\'єднання з сервером.');
                btn.disabled = false;
            }
        });
    }

    // 4. ЛОГІКА ВІДОБРАЖЕННЯ ПРОФІЛЮ (show.blade.php)
    const profileData = document.getElementById('profileData');
    if (profileData) {
        loadProfileData(profileData, token);
    }

    // 5. ЛОГІКА РЕДАГУВАННЯ ПРОФІЛЮ (edit.blade.php)
    const editForm = document.getElementById('editForm');
    if (editForm) {
        editForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData();
            
            if(document.getElementById('name').value) formData.append('name', document.getElementById('name').value);
            if(document.getElementById('email').value) formData.append('email', document.getElementById('email').value);
            if(document.getElementById('password').value) formData.append('password', document.getElementById('password').value);
            if(document.getElementById('avatar').files[0]) formData.append('avatar', document.getElementById('avatar').files[0]);

            try {
                // Використовуємо POST запит згідно з вашими маршрутами api.php
                const res = await fetch('/api/profile', {
                    method: 'POST', 
                    headers: { 
                        'Authorization': 'Bearer ' + token, 
                        'Accept': 'application/json' 
                    },
                    body: formData
                });

                if (res.ok) {
                    alert('Профіль успішно оновлено!');
                    window.location.href = '/profile';
                } else {
                    const data = await res.json();
                    alert('Помилка оновлення: ' + JSON.stringify(data.errors || data.message));
                }
            } catch (err) {
                alert('Сталася помилка при відправці запиту на збереження.');
            }
        });
    }
});

// ==========================================
// Функція завантаження даних профілю
// ==========================================
async function loadProfileData(container, token) {
    try {
        const res = await fetch('/api/profile', {
            headers: { 'Authorization': 'Bearer ' + token, 'Accept': 'application/json' }
        });
        
        const data = await res.json();

        if (res.ok) {
            // Враховуємо структуру даних (якщо використовується UserResource, дані в data.data)
            const user = data.data ? data.data : data; 
            
            let html = `<p><strong>Ім'я:</strong> ${user.name}</p>
                        <p><strong>Email:</strong> ${user.email}</p>`;
            
            if (user.avatar) {
                // Якщо сервер повертає лише шлях, додаємо /storage/, інакше виводимо як є
                const avatarUrl = user.avatar.startsWith('http') ? user.avatar : '/storage/' + user.avatar;
                html += `<div><p><strong>Аватар:</strong></p><img src="${avatarUrl}" width="150" style="border-radius: 8px;"></div>`;
            }
            container.innerHTML = html;
            
        } else if (res.status === 401) {
            // Найважливіший фікс: розлогінюємо ТІЛЬКИ якщо токен недійсний
            alert("Ваша сесія закінчилася. Будь ласка, увійдіть знову.");
            window.logout();
        } else {
            // Якщо сервер повернув 500 (наприклад, через відсутній метод show), покажемо помилку на екрані
            container.innerHTML = `<p style="color:red;">Помилка сервера (Код ${res.status}): ${data.message || 'Перевірте метод show в контролері'}</p>`;
        }
    } catch (error) {
        container.innerHTML = `<p style="color:red;">Помилка з'єднання з API.</p>`;
    }
}