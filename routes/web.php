<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

/*
|--------------------------------------------------------------------------
| Web Routes (Веб-маршрути для відображення інтерфейсу)
|--------------------------------------------------------------------------
|
| Тут реєструються маршрути, які відповідають за завантаження Blade-шаблонів.
| Відповідно до ТЗ, проєкт має повноцінний браузерний інтерфейс. Ці веб-сторінки
| є графічною оболонкою, яка взаємодіє з бекенд-ендпоінтами через клієнтський JS.
|
*/

/**
 * Головна сторінка застосунку (Welcome сторінка).
 * Завантажує шаблон `resources/views/welcome-api.blade.php`, який слугує
 * стартовою точкою проєкту та містить посилання на авторизацію/профіль.
 */
Route::get('/', function () {
    return view('welcome-api');
});

// =========================================================================
// МАРШРУТИ СТОРІНОК АВТЕНТИФІКАЦІЇ
// =========================================================================

/**
 * Сторінка реєстрації нового користувача.
 * Рендерить Blade-шаблон `resources/views/auth/register.blade.php`.
 */
Route::get('/register', function () {
    return view('auth.register');
});

/**
 * Сторінка авторизації (Вхід до системи).
 * Рендерить Blade-шаблон `resources/views/auth/login.blade.php`.
 */
Route::get('/login', function () {
    return view('auth.login');
});

// =========================================================================
// МАРШРУТИ СТОРІНОК ОСОБИСТОГО КАБІНЕТУ
// =========================================================================

/**
 * Сторінка відображення даних користувача (Профіль).
 * Рендерить Blade-шаблон `resources/views/profile/show.blade.php`.
 * При завантаженні JS-скрипт автоматично виконує запит до API для виведення інформації.
 */
Route::get('/profile', function () {
    return view('profile.show');
});

/**
 * Сторінка зміни даних профілю (Редагування).
 * Рендерить Blade-шаблон `resources/views/profile/edit.blade.php`.
 * Забезпечує графічний інтерфейс для оновлення імені, email, пароля та зміни аватара.
 */
Route::get('/profile/edit', function () {
    return view('profile.edit');
});

// =========================================================================
// МАРШРУТ АВТОМАТИЧНОЇ ДОКУМЕНТАЦІЇ ПРОЄКТУ
// =========================================================================

/**
 * Маршрут для відображення інструкції проєкту прямо у браузері.
 * * Відповідно до обов'язкових вимог ТЗ, проєкт має містити інструкцію запуску в README.
 * Цей маршрут динамічно зчитує файл `README.md` з кореня, конвертує його в HTML 
 * та виводить у зручному для читання вигляді зі стилізацією блоків коду.
 */
Route::get('/readme', function () {
    // Визначаємо абсолютний шлях до файлу README.md у корені веб-застосунку
    $readmePath = base_path('README.md');
    
    // Перевіряємо фізичну наявність файлу на сервері, щоб уникнути фатальної помилки
    if (!file_exists($readmePath)) {
        return "Файл README.md не знайдено в корені проєкту.";
    }

    // Зчитуємо сирий вміст файлу (текст у форматі Markdown)
    $markdown = file_get_contents($readmePath);
    
    // Використовуємо вбудований у Laravel хелпер Str::markdown()
    // для конвертації розмітки Markdown у валідний HTML-код
    $html = Str::markdown($markdown);
    
    // Повертаємо сформовану сторінку з кастомними CSS-стилями для гарного відображення
    return "
        <div style='max-width: 800px; margin: 40px auto; font-family: sans-serif; line-height: 1.6; color: #333;'>
            <a href='/' style='color: #3b82f6; text-decoration: none;'>&larr; Назад на головну</a>
            <hr style='margin: 20px 0; border: 0; border-top: 1px solid #eee;'>
            {$html}
        </div>
        <style>
            pre { background: #1f2937; color: white; padding: 15px; border-radius: 8px; overflow-x: auto; margin-bottom: 15px;}
            code { background: #f3f4f6; padding: 2px 6px; border-radius: 4px; font-family: monospace;}
            h1, h2, h3 { color: #111; margin-top: 20px; margin-bottom: 10px;}
            ul, ol { padding-left: 20px; margin-bottom: 15px;}
        </style>
    ";
});