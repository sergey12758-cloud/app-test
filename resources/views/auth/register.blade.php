@extends('layouts.app')

@section('content')
    <h2 style="text-align: center; margin-bottom: 20px; color: #1f2937;">Реєстрація</h2>
    
    <form id="regForm">
        <input type="text" name="name" placeholder="Ваше ім'я" required>
        
        <input type="email" name="email" placeholder="Email" required>
        
        <input type="password" name="password" placeholder="Пароль" required>
        
        <input type="password" name="password_confirmation" placeholder="Повторіть пароль" required>
        
        <button type="submit">Зареєструватися</button>
    </form>
@endsection