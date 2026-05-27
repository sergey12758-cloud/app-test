@extends('layouts.app')

@section('content')
    <h2 style="text-align: center; margin-bottom: 20px; color: #1f2937;">Вхід у систему</h2>
    
    <form id="loginForm">
        <input type="email" name="email" placeholder="Email" required>
        
        <input type="password" name="password" placeholder="Пароль" required>
        
        <button type="submit">Увійти</button>
    </form>
@endsection