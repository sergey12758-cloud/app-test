@extends('layouts.app')

@section('content')
    <div style="text-align: center; position: relative;">
        
        <h2>Ласкаво просимо до API Test</h2>
        <p style="color: #6b7280; margin-bottom: 20px;">Головна сторінка тестового проєкту</p>
        
        <img src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=800&q=80" 
             alt="Головна картинка" 
             style="max-width: 100%; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); margin-bottom: 10px;">

        <a href="/readme" target="_blank" class="readme-link">
            📄 README.md
        </a>

    </div>

    <style>
        /* Стилізація та позиціонування посилання на документацію */
        .readme-link {
            /* Абсолютне позиціонування зміщує елемент у самий низ (`bottom: -20px`) 
                та притискає до правого краю (`right: 0`) батьківського контейнера.
            */
            position: absolute; 
            bottom: -20px; 
            right: 0; 
            font-size: 12px; 
            color: #9ca3af; /* Спокійний сірий колір, що не відволікає увагу */
            text-decoration: none; 
            /* Плавний перехід кольору тривалістю 0.2 секунди при наведенні курсору */
            transition: color 0.2s;
        }
        
        /* Ефект при наведенні миші на посилання */
        .readme-link:hover {
            color: #3b82f6; /* Зміна кольору на фірмовий синій */
            text-decoration: underline; /* Додавання підкреслення */
        }
    </style>
@endsection