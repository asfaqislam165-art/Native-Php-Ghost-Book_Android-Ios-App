<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>GhostBook - Authentication</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased">
    <div class="auth-shell min-h-screen flex flex-col justify-center items-center px-4 py-6">
        <a href="{{ route('home') }}" class="mb-6 text-2xl font-bold tracking-tight text-white">
            Ghost<span style="color: #d9b779;">Book</span>
        </a>
        <div class="auth-card w-full max-w-md p-6 rounded-2xl">
            {{ $slot }}
        </div>
    </div>
</body>
</html>