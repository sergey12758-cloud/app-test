<?php

namespace App\Models;

// Підключення базових класів фреймворку Laravel
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

/**
 * Клас моделі User (Користувач)
 * * Наслідується від Authenticatable, що дозволяє використовувати модель 
 * у вбудованій системі автентифікації та авторизації Laravel.
 */
class User extends Authenticatable
{
    /**
     * ПІДКЛЮЧЕННЯ ТРЕЙТІВ (Traits)
     * * HasApiTokens — додає функціонал Laravel Sanctum для генерації та перевірки Bearer-токенів доступу.
     * HasFactory — дозволяє використовувати фабрики (Factories) для генерації тестових даних у БД.
     * Notifiable  — надає можливість надсилати користувачу сповіщення (Email, SMS, Database тощо).
     */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * МАСОВЕ ЗАПОВНЕННЯ (Mass Assignment)
     * * Атрибути (колонки таблиці `users`), які дозволено масово заповнювати
     * за допомогою методів User::create() або $user->update().
     * Захищає базу даних від вразливості Mass Assignment (підміни сторонніх полів).
     */
    protected $fillable = [
        'name',     // Ім'я користувача
        'email',    // Електронна адреса (унікальна в межах таблиці)
        'password', // Хеш пароля доступу
        'avatar',   // Шлях до завантаженого файлу зображення профілю
    ];

    /**
     * ПРИХОВАНІ ПОЛЯ (Hidden Attributes)
     * * Перелічені атрибути будуть автоматично виключені (вирізані) з результатів,
     * коли модель конвертується в масив (toArray()) або формат JSON.
     * Це гарантує, що конфіденційні дані не витечуть в API-відповіді.
     */
    protected $hidden = [
        'password',       // Приховуємо хеш пароля
        'remember_token', // Приховуємо токен сесії "запам'ятати мене"
    ];

    /**
     * ПРИВЕДЕННЯ ТИПІВ (Attribute Casting)
     * * Визначає, як Laravel має автоматично перетворювати типи даних 
     * під час зчитування з бази або запису в неї.
     */
    protected $casts = [
        // Конвертує рядок дати з БД в об'єкт Carbon (DateTime) для зручної роботи
        'email_verified_at' => 'datetime',
        
        // Автоматично хешує пароль за допомогою алгоритму bcrypt/argon2 
        // під час збереження у БД через методи масового заповнення.
        // Завдяки цьому більше не потрібно вручну викликати Hash::make() при реєстрації чи оновленні.
        'password' => 'hashed',
    ];
}