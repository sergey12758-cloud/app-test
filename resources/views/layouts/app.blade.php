<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>App Test</title>
    
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    
    <script src="{{ asset('js/api.js') }}" defer></script>

    <style>
        /* Глобальне скидання відступів та базові налаштування блочної моделі */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background-color: #f3f4f6; 
            color: #333; 
            line-height: 1.6; 
        }

        /* Стилізація головної навігаційної панелі (Navbar) */
        nav { 
            background-color: #1f2937; 
            padding: 15px 30px; 
            display: flex; 
            gap: 20px; 
            align-items: center; 
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); 
        }
        
        nav a { 
            color: #f3f4f6; 
            text-decoration: none; 
            font-weight: 500; 
            font-size: 15px; 
            transition: color 0.2s; 
        }
        
        nav a:hover { color: #60a5fa; }
        
        /* Кнопка "Вийти" (Logout) на панелі навігації */
        nav button { 
            background-color: #ef4444; 
            color: white; 
            border: none; 
            padding: 8px 16px; 
            border-radius: 6px; 
            cursor: pointer; 
            transition: background 0.2s; 
        }
        
        nav button:hover { background-color: #dc2626; }
        
        /* КЛАСИ ДЛЯ ДИНАМІЧНОЇ ВИДИМОСТІ ЕЛЕМЕНТІВ НАВІГАЦІЇ
            * .guest-only: показується неавторизованим користувачам (Вхід/Реєстрація).
            * .auth-only: приховано за замовчуванням (display: none). Наш скрипт `api.js`
              автоматично перевірить наявність токена в localStorage і переключить 
              цей стиль на `inline-block`, якщо сесія активна.
        */
        .guest-only { display: inline-block; }
        .auth-only { display: none; }

        /* Контейнер для основного вмісту сторінок */
        main { 
            padding: 30px; 
            max-width: 1200px; 
            margin: 0 auto; 
        }
        
        /* Уніфіковані стилі для форм автентифікації та редагування */
        form { 
            background: white; 
            padding: 20px; 
            border-radius: 8px; 
            box-shadow: 0 2px 4px rgba(0,0,0,0.1); 
            max-width: 500px; 
            margin: 0 auto; 
        }
        
        form input { 
            width: 100%; 
            padding: 10px; 
            margin-bottom: 15px; 
            border: 1px solid #d1d5db; 
            border-radius: 6px; 
        }
        
        form button { 
            background-color: #3b82f6; 
            color: white; 
            border: none; 
            padding: 10px 15px; 
            border-radius: 6px; 
            cursor: pointer; 
            width: 100%; 
            font-size: 16px; 
        }
        
        form button:hover { background-color: #2563eb; }
    </style>
</head>
<body>

    <nav>
        <a href="/">Головна</a>
        
        <a href="/login" class="guest-only">Вхід</a>
        <a href="/register" class="guest-only">Реєстрація</a>
        
        <a href="/profile" class="auth-only">Профіль</a>
        <button onclick="window.logout()" class="auth-only">Вийти</button>
    </nav>

    <main>
        @yield('content')
    </main>

</body>
</html>