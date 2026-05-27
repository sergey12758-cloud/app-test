<?php

namespace App\Http\Controllers\Api;

// Підключення базових компонентів Laravel
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

/**
 * Клас ProfileController
 * * Відповідає за обробку запитів, пов'язаних із переглядом 
 * та редагуванням особистих даних профілю автентифікованого користувача.
 */
class ProfileController extends Controller
{
    /**
     * Отримання даних профілю користувача.
     * * Маршрут: GET /api/profile
     * * @param  Request  $request  Поточний HTTP-запит, що містить екземпляр автентифікованого юзера.
     * @return UserResource       Обгортка ресурсу для приведення даних до єдиного стандарту JSON.
     */
    public function show(Request $request)
    {
        // Метод $request->user() автоматично витягує модель користувача,
        // яка закріплена за поточним Bearer-токеном через middleware Sanctum.
        return new UserResource($request->user());
    }

    /**
     * Оновлення профілю користувача.
     * * Маршрут: PUT /api/profile (через фронтенд надходить як POST з _method=PUT)
     * * @param  Request  $request  Поточний HTTP-запит з масивом нових даних та файлом аватара.
     * @return \Illuminate\Http\JsonResponse JSON-відповідь про статус виконання та оновлені дані.
     */
    public function update(Request $request)
    {
        // Отримуємо поточний екземпляр моделі користувача для подальшої модифікації
        $user = $request->user();

        // ІНЛАЙН-ВАЛІДАЦІЯ ВХІДНИХ ДАНИХ
        // Правило 'sometimes' означає, що поле валідується лише тоді, коли воно присутнє в запиті.
        // Це дозволяє виконувати часткове оновлення профілю (наприклад, змінити тільки ім'я).
        $validated = $request->validate([
            'name'     => 'sometimes|string|max:255',
            // Перевірка унікальності Email. Конструкція '...email,' . $user->id вказує Laravel
            // ігнорувати ID поточного користувача, інакше система видасть помилку "email вже зайнятий"
            // при спробі зберегти форму без зміни самої адреси електронної пошти.
            'email'    => 'sometimes|email|unique:users,email,' . $user->id,
            'password' => 'sometimes|min:8',
            // Обмеження для файлу: має бути зображенням (jpg, png, webp тощо) розміром не більше 2МБ (2048 КБ)
            'avatar'   => 'sometimes|image|max:2048',
        ]);

        // ПРИСВОЄННЯ НОВИХ ЗНАЧЕНЬ (Якщо вони пройшли валідацію)
        if (isset($validated['name'])) {
            $user->name = $validated['name'];
        }
        
        if (isset($validated['email'])) {
            $user->email = $validated['email'];
        }
        
        if (isset($validated['password'])) {
            // Завдяки налаштуванню $casts['password' => 'hashed'] у моделі User, 
            // ручний виклик Hash::make() тут дублює автоматику, але залишений для наочності структури.
            $user->password = Hash::make($validated['password']);
        }
        
        // РОБОТА З ФАЙЛОВОЮ СИСТЕМОЮ (Завантаження аватара)
        if ($request->hasFile('avatar')) {
            
            // Якщо у користувача вже встановлено старий аватар — видаляємо його physical-файл з диска,
            // щоб не засмічувати сервер мертвими файлами під час кожної зміни іконки.
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            
            // Зберігаємо новий файл у папку `storage/app/public/avatars`.
            // Метод store() автоматично генерує унікальне хеш-ім'я для файлу з метою безпеки.
            $path = $request->file('avatar')->store('avatars', 'public');
            
            // Записуємо відносний шлях до файлу (наприклад, "avatars/xyz.png") у колонку `avatar` таблиці БД
            $user->avatar = $path;
        }

        // Зберігаємо всі внесені зміни в базу даних (виконується SQL запит UPDATE)
        $user->save();

        // ПОВЕРНЕННЯ УНІФІКОВАНОЇ ВІДПОВІДІ
        // Повертаємо HTTP-статус 200 (OK), текстове повідомлення для фронтенду 
        // та свіжі дані користувача, трансформовані через UserResource.
        return response()->json([
            'message' => 'Профіль успішно оновлено',
            'data'    => new UserResource($user)
        ]);
    }
}