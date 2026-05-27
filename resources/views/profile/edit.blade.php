@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-xl shadow-md">
    <h2 class="text-2xl font-bold mb-6 text-gray-800 border-b pb-4">Редагувати профіль</h2>
    
    <form id="editForm" enctype="multipart/form-data">
        
        <div style="margin-bottom: 15px; text-align: left;">
            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Ім'я:</label>
            <input type="text" name="name" id="editName" placeholder="Нове ім'я" required>
        </div>
        
        <div style="margin-bottom: 15px; text-align: left;">
            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Електронна адреса (Email):</label>
            <input type="email" name="email" id="editEmail" placeholder="Новий Email" required>
        </div>
        
        <div style="margin-bottom: 15px; text-align: left;">
            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Пароль (заповнюйте лише для зміни):</label>
            <input type="password" name="password" placeholder="Новий пароль (мінімум 8 символів)">
        </div>
        
        <div style="margin-bottom: 20px; text-align: left;">
            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Іконка профілю (Аватар):</label>
            <input type="file" name="avatar" accept="image/*" style="border: none; padding: 0;">
            
            <div id="currentAvatarPreview" style="margin-top: 10px;"></div>
        </div>
        
        <button type="submit">Зберегти зміни</button>
        
        <a href="/profile" style="display: block; text-align: center; margin-top: 15px; color: #4b5563; text-decoration: none;">Скасувати</a>
    </form>
</div>
@endsection