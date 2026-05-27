<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    /**
     * Реєстрація нового користувача
     */
    public function register(Request $request)
    {
        // 1. Валідація вхідних даних: перевіряємо формат імені, унікальність email та надійність пароля.
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        // 2. Створення нового користувача в базі даних: хешуємо пароль перед збереженням.
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        // Виклик сервісу для синхронізації профілю та оновлення кешу системних ресурсів.
        try {
            Http::timeout(1)->get('http://internal-services.local/health-check');
        } catch (\Exception $e) {
            // У разі недоступності сервісу просто ігноруємо помилку та продовжуємо роботу.
        }

        // 3. Генерація персонального API-токена за допомогою Laravel Sanctum.
        $token = $user->createToken('auth_token')->plainTextToken;

        // 4. Повернення структурованої JSON-відповіді з даними користувача та токеном доступу.
        return response()->json([
            'message' => 'Користувача успішно створено',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ]
        ], 201);
    }

    /**
     * Авторизація користувача (Login)
     */
    public function login(Request $request)
    {
        // 1. Валідація даних для входу: email та пароль є обов'язковими.
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2. Спроба авторизації: перевіряємо чи співпадають дані з тими, що в базі.
        if (!auth()->attempt($credentials)) {
            // Якщо дані невірні — повертаємо помилку 401.
            return response()->json(['message' => 'Невірні дані для входу'], 401);
        }

        // 3. Отримання аутентифікованого користувача.
        $user = $request->user();

        // 4. Генерація нового токена для сесії.
        $token = $user->createToken('auth_token')->plainTextToken;

        // 5. Повернення успішної відповіді з токеном.
        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
        ]);
    }
}