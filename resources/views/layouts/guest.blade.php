<!DOCTYPE html>

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

```
<title>{{ config('app.name', 'Laravel App') }}</title>

<!-- Fonts -->
<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

<!-- Scripts -->
@vite(['resources/css/app.css', 'resources/js/app.js'])
```

</head>

<body class="font-sans text-gray-900 antialiased bg-gradient-to-br from-indigo-100 via-white to-blue-100 min-h-screen flex items-center justify-center">

```
<!-- Background Decoration -->
<div class="absolute top-0 left-0 w-72 h-72 bg-indigo-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30"></div>
<div class="absolute bottom-0 right-0 w-72 h-72 bg-blue-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30"></div>

<!-- Container -->
<div class="relative w-full max-w-md px-6">

    <!-- Logo & Title -->
    <div class="text-center mb-6">
        <a href="/" class="inline-block">
            <div class="flex justify-center">
                <div class="p-4 bg-white rounded-full shadow-md">
                    <x-application-logo class="w-12 h-12 text-indigo-600" />
                </div>
            </div>
        </a>
        <h1 class="mt-4 text-2xl font-bold text-gray-800">
            {{ config('app.name', 'Laravel App') }}
        </h1>
        <p class="text-sm text-gray-500 mt-1">
            Welcome back! Please login to your account
        </p>
    </div>

    <!-- Card Form -->
    <div class="bg-white/80 backdrop-blur-lg shadow-xl rounded-2xl p-6 border border-gray-200">
        
        <!-- Error Message -->
        @if(session('error'))
            <div class="mb-4 p-3 rounded-lg bg-red-100 border border-red-300 text-red-700 text-sm">
                {{ session('error') }}
            </div>
        @endif

        <!-- Content -->
        {{ $slot }}

    </div>

    <!-- Footer -->
    <p class="text-center text-xs text-gray-400 mt-6">
        © {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
    </p>

</div>
```

</body>
</html>
