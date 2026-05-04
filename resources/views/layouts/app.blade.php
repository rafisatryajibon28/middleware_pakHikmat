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

<body class="font-sans bg-gradient-to-br from-gray-100 via-gray-50 to-gray-200 min-h-screen">

```
<!-- Navbar -->
<nav class="bg-white shadow-md border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <h1 class="text-lg font-bold text-gray-800">
            {{ config('app.name', 'Laravel App') }}
        </h1>

        <div>
            @include('layouts.navigation')
        </div>
    </div>
</nav>

<!-- Container -->
<div class="max-w-6xl mx-auto mt-8 px-4">

    <!-- Alert Error -->
    @if(session('error'))
        <div class="mb-6 p-4 rounded-lg bg-red-100 border border-red-300 text-red-700 shadow-sm">
            <strong>Error:</strong> {{ session('error') }}
        </div>
    @endif

    <!-- Alert Success -->
    @if(session('success'))
        <div class="mb-6 p-4 rounded-lg bg-green-100 border border-green-300 text-green-700 shadow-sm">
            <strong>Success:</strong> {{ session('success') }}
        </div>
    @endif

    <!-- Header -->
    @isset($header)
        <div class="mb-6 bg-white shadow-sm rounded-xl p-6 border border-gray-200">
            <h2 class="text-xl font-semibold text-gray-800">
                {{ $header }}
            </h2>
        </div>
    @endisset

    <!-- Main Content -->
    <main class="bg-white rounded-xl shadow-md p-6 border border-gray-200">
        {{ $slot }}
    </main>

</div>
```

</body>
</html>
