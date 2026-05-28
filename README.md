# app-test: REST API Project

Проєкт app-test є легковажним та високоефективним REST API застосунком, побудованим на базі фреймворку Laravel 12 та призначеним для демонстрації базових можливостей автентифікації користувачів, безпечного доступу до даних та інтеграції з асинхронним інтерфейсом. Основною метою створення даного застосунку є забезпечення функціоналу реєстрації, входу та виходу користувачів з використанням токенів Laravel Sanctum, що гарантує високий рівень безпеки сесій. Проєкт базується на API-first підході, де всі дії з даними здійснюються виключно через REST API у форматі JSON, а для забезпечення цілісності та безпеки вхідних даних впроваджено класи Form Request, що дозволяють винести логіку валідації за межі контролерів. Інтерфейс користувача реалізовано за допомогою Blade-шаблонів та JavaScript з використанням Axios, що забезпечує асинхронну взаємодію з сервером без необхідності перезавантаження сторінок.

## Технологічний стек

PHP: 8.2+
Framework: Laravel 12
Database: MySQL
Автентифікація: Laravel Sanctum (Bearer Token)
Документація: Swagger / OpenAPI
Фронтенд: Blade + Axios

## API Ендпоінти

| Метод | Маршрут | Опис |
| :--- | :--- | :--- |
| POST | /api/register | Реєстрація нового користувача |
| POST | /api/login | Вхід та отримання токена |
| GET | /api/profile | Отримання даних профілю |
| POST | /api/logout | Вихід із системи |

### Приклад авторизації
Для захищених маршрутів (наприклад, /api/profile) необхідно передавати токен у заголовку запиту:
Authorization: Bearer {token}


## 🔗 Посилання на проєкт

* **GitHub Репозиторій:** [https://github.com/sergey12758-cloud/app-test](https://github.com/sergey12758-cloud/app-test)

---

## 🚀 Прямі посилання для перевірки в браузері

Якщо проєкт запущено локально (наприклад, через `php artisan serve` на порту 8000), ви можете перейти за цими посиланнями:

* 🏠 **Головна сторінка:** [http://localhost:8000](http://localhost:8000)
* 📝 **Сторінка реєстрації:** [http://localhost:8000/register](http://localhost:8000/register)
* 🔑 **Сторінка авторизації:** [http://localhost:8000/login](http://localhost:8000/login)
* 👤 **Мій профіль:** [http://localhost:8000/profile](http://localhost:8000/profile)
* 📄 **Документація:** [http://localhost:8000/readme](http://localhost:8000/readme)

---

## 🛠️ Інструкція із запуску проєкту (Локально)

### 1. Клонування та залежності
```bash
git clone [https://github.com/sergey12758-cloud/app-test.git](https://github.com/sergey12758-cloud/app-test.git)
cd app-test
composer install
npm install
npm run dev