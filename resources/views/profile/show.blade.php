@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-xl shadow-md">
    
    <h2 class="text-2xl font-bold mb-6 text-gray-800 border-b pb-4">Мій профіль</h2>
    
    <div id="profileData" class="space-y-4">
        
        <div class="animate-pulse flex space-x-4">
            <div class="flex-1 space-y-4 py-1">
                <div class="h-4 bg-gray-200 rounded w-3/4"></div>
                <div class="h-4 bg-gray-200 rounded w-1/2"></div>
            </div>
        </div>
        
        <p class="text-gray-600 italic">Завантаження даних профілю...</p>
        
    </div>
</div>
@endsection