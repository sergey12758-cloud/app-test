/**
 * АВТОМАТИЧНЕ ДОДАВАННЯ BEARER ТОКЕНА ДО КОЖНОГО ЗАПИТУ AXIOS (Request Interceptor)
 * * Перехоплювач запитів спрацьовує автоматично перед відправкою БУДЬ-ЯКОГО запиту через Axios.
 * Він перевіряє наявність збереженого токена у браузерному сховищі localStorage і, 
 * якщо той існує, прикріплює його в HTTP-заголовок Authorization.
 */
axios.interceptors.request.use(config => {
    const token = localStorage.getItem('token');
    if (token) {
        // Формуємо стандартний заголовок авторизації Bearer
        config.headers.Authorization = `Bearer ${token}`;
    }
    // Вказуємо серверу, що очікуємо відповідь суворо у форматі JSON (захист від повернення HTML-помилок)
    config.headers.Accept = 'application/json';
    return config;
});

/**
 * ПЕРЕВІРКА НА ПРОСТРОЧЕНИЙ АБО НЕДІЙСНИЙ ТОКЕН (Response Interceptor)
 * * Перехоплювач відповідей аналізує всі HTTP-статуси, що повертає бекенд.
 * Якщо сервер повертає статус 401 (Unauthorized), це означає, що токен застарів, 
 * видалений з БД або недійсний. У цьому випадку скрипт очищує localStorage та редиректить на вхід.
 */
axios.interceptors.response.use(
    response => response, // Якщо відповідь успішна (код 2xx), просто пропускаємо її далі
    error => {
        // Перевіряємо, чи повернув сервер помилку з кодом 401
        if (error.response && error.response.status === 401) {
            localStorage.removeItem('token'); // Видаляємо мертвий токен зі сховища клієнта
            
            // Якщо користувач зараз НЕ перебуває на сторінці логіну, перенаправляємо його туди
            if (window.location.pathname !== '/login') {
                window.location.href = '/login';
            }
        }
        return Promise.reject(error); // Передаємо об'єкт помилки далі в блок catch для локальної обробки
    }
);

/**
 * ІНІЦІАЛІЗАЦІЯ СТОРІНКИ ТА КЕРУВАННЯ ЕЛЕМЕНТАМИ НАВІГАЦІЇ
 * * Спрацьовує одразу після повного завантаження структури HTML-документа (DOM).
 */
document.addEventListener('DOMContentLoaded', () => {
    const token = localStorage.getItem('token');
    
    // ДИНАМІЧНЕ ВІДОБРАЖЕННЯ КНОПОК НАВІГАЦІЇ (Navbar)
    // Залежно від стану сесії (є токен чи ні), перемикаємо видимість посилань гостя чи юзера.
    if (token) {
        document.querySelectorAll('.auth-only').forEach(el => el.style.display = 'inline-block'); // Показуємо "Профіль", "Вийти"
        document.querySelectorAll('.guest-only').forEach(el => el.style.display = 'none');       // Приховуємо "Вхід", "Реєстрація"
    } else {
        document.querySelectorAll('.auth-only').forEach(el => el.style.display = 'none');
        document.querySelectorAll('.guest-only').forEach(el => el.style.display = 'inline-block');
    }

    // ПРЕ-ЗАПОВНЕННЯ ФОРМИ НА СТОРІНЦІ РЕДАГУВАННЯ
    // Якщо на поточній сторінці знайдено форму `editForm` і користувач авторизований,
    // миттєво робимо запит до API, щоб підставити його актуальні дані в текстові інпути.
    const editForm = document.getElementById('editForm');
    if (editForm && token) {
        axios.get('/api/profile')
            .then(res => {
                const user = res.data.data; // Витягуємо дані користувача з обгортки ресурсу Laravel
                
                // Наповнюємо поля форми значеннями з бази даних
                document.getElementById('editName').value = user.name;
                document.getElementById('editEmail').value = user.email;
                
                // Якщо у користувача вже є завантажений аватар, малюємо його прев'ю
                if (user.avatar) {
                    document.getElementById('currentAvatarPreview').innerHTML = `
                        <p style="font-size: 13px; color: #6b7280; margin-bottom: 5px;">Поточний аватар:</p>
                        <img src="${user.avatar}" width="80" style="border-radius: 8px; object-fit: cover;">
                    `;
                }
            })
            .catch(() => {
                alert('Не вдалося завантажити дані для редагування.');
            });
    }
});

/**
 * ГЛОБАЛЬНА ФУНКЦІЯ ДЛЯ ВИХОДУ З СИСТЕМИ (Logout)
 * * Робимо асинхронний POST-запит на бекенд для деактивації токена у базі даних,
 * після чого повністю чистимо клієнтську сесію. Спроба зловити catch ігнорується,
 * оскільки редирект має відбутися в будь-якому випадку.
 */
window.logout = async () => {
    await axios.post('/api/logout').catch(() => {});
    localStorage.removeItem('token'); // Видаляємо токен з пам'яті браузера
    window.location.href = '/login';   // Перенаправляємо на сторінку входу
};

/**
 * ЄДИНИЙ ЦЕНТРАЛІЗОВАНИЙ ОБРОБНИК ДЛЯ ВСІХ ФОРМ У ПРОЄКТІ
 * * Замість створення десятків окремих скриптів, подія перехоплюється на рівні всього документа.
 * Ми перевіряємо атрибут `id` форми, яка ініціювала відправку (`submit`), скасовуємо 
 * перезавантаження сторінки через `e.preventDefault()` і відправляємо дані через Axios.
 */
document.addEventListener('submit', async (e) => {
    e.preventDefault(); // Скасовуємо дефолтну браузерну відправку форми на перезавантаження
    const form = e.target; // Отримуємо посилання на саму форму, яку наразі сабмітять
    
    try {
        // Обробика форми ВХОДУ (Login)
        if (form.id === 'loginForm') {
            const res = await axios.post('/api/login', { 
                email: form.email.value, 
                password: form.password.value 
            });
            // Зберігаємо згенерований бекендом токен у локальне сховище клієнта
            localStorage.setItem('token', res.data.access_token);
            window.location.href = '/profile'; // Перехід в особистий кабінет
        } 
        
        // Обробка форми РЕЄСТРАЦІЇ (Register)
        else if (form.id === 'regForm') {
            // Використовуємо конструктор FormData, який автоматично зчитує всі поля форми
            // (name, email, password, password_confirmation) на основі їхніх атрибутів `name`.
            await axios.post('/api/register', new FormData(form));
            alert('Реєстрація успішна! Тепер ви можете увійти.');
            window.location.href = '/login';
        }
        
        // Обробка форми РЕДАГУВАННЯ ПРОФІЛЮ (Edit Profile)
        else if (form.id === 'editForm') {
            const formData = new FormData(form);
            
            /**
             * КРИТИЧНИЙ АРХІТЕКТУРНИЙ ХАК ДЛЯ LARAVEL / PHP:
             * Нам потрібно виконати оновлення за REST-стандартом `PUT`. 
             * Проте PHP нативно НЕ вміє розпарсити бінарні файли (multipart/form-data), 
             * якщо вони надходять через PUT чи PATCH запити (масив $_FILES залишається порожнім).
             * Для вирішення цієї проблеми ми відправляємо запит як POST, але додаємо спеціальне 
             * поле `_method` зі значенням `PUT`. Laravel перехоплює цей параметр, підміняє 
             * HTTP-метод "на льоту" всередині фреймворку, і водночас успішно приймає файл аватара.
             */
            formData.append('_method', 'PUT'); 
            
            await axios.post('/api/profile', formData); // Надсилаємо сформовану дату на бекенд
            alert('Профіль успішно оновлено!');
            window.location.href = '/profile';
        }
    } catch (err) {
        // ОБРОБКА ПОМИЛОК ВАЛІДАЦІЇ БЕКЕНДУ (HTTP 422 Unprocessable Content)
        // Якщо Laravel валідатор відхилив запит (наприклад, email вже зайнятий або пароль короткий),
        // ми розбираємо отриманий масив помилок і виводимо їх користувачу через alert().
        if (err.response && err.response.status === 422) {
            const errors = err.response.data.errors;
            let message = 'Помилка валідації:\n';
            for (let key in errors) {
                message += errors[key].join('\n') + '\n';
            }
            alert(message);
        } else {
            // Обробка інших помилок (наприклад, 500 помилка сервера або втрата мережі)
            alert('Помилка: ' + (err.response?.data?.message || 'Щось пішло не так'));
        }
    }
});

/**
 * ВІДОБРАЖЕННЯ ДАНИХ ПРОФІЛЮ (На сторінці перегляду)
 * * Якщо на сторінці існує контейнер `profileData`, скрипт завантажує дані поточного юзера 
 * з ендпоінту `/api/profile` та динамічно будує блоки всередині інтерфейсу.
 */
const profileDataContainer = document.getElementById('profileData');
if (profileDataContainer) {
    axios.get('/api/profile')
        .then(res => {
            const user = res.data.data; // Отримуємо чистий об'єкт користувача з трансформера Laravel
            
            // Формуємо текстові блоки з даними
            let html = `<p><strong>Ім'я:</strong> ${user.name}</p>
                        <p><strong>Email:</strong> ${user.email}</p>`;
            
            // Якщо бекенд повернув сформований URL аватара, додаємо зображення до макету сторінки
            if (user.avatar) {
                html += `<div style="margin-top: 15px;">
                            <p><strong>Аватар:</strong></p>
                            <img src="${user.avatar}" width="150" style="border-radius: 8px; object-fit: cover;">
                         </div>`;
            }
            
            // Додаємо кнопку переходу на сторінку редагування для зручності навігації
            html += `<br><a href="/profile/edit" style="display: inline-block; background-color: #4b5563; color: white; padding: 8px 16px; border-radius: 6px; text-decoration: none; margin-top: 10px;">Редагувати профіль</a>`;
            
            // Повністю замінюємо Skeleton Loader на згенерований динамічний HTML-вміст
            profileDataContainer.innerHTML = html;
        })
        .catch(() => {
            // Відображення блоку помилки, якщо запит за токеном завалився
            profileDataContainer.innerHTML = `<p style="color: red;">Не вдалося завантажити дані профілю.</p>`;
        });
}