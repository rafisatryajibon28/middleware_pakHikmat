<nav x-data="{ open: false }" class="bg-white/80 backdrop-blur-md border-b border-gray-200 shadow-sm sticky top-0 z-50">

```
<div class="max-w-7xl mx-auto px-6">
    <div class="flex justify-between h-16 items-center">

        <!-- LEFT -->
        <div class="flex items-center space-x-8">
            
            <!-- Logo -->
            <a href="{{ route('dashboard') }}" class="flex items-center space-x-2">
                <x-application-logo class="h-8 w-auto text-indigo-600" />
                <span class="font-bold text-gray-800 text-lg">
                    {{ config('app.name', 'App') }}
                </span>
            </a>

            <!-- Menu -->
            <div class="hidden sm:flex items-center space-x-6">
                <a href="{{ route('dashboard') }}"
                   class="text-sm font-medium px-3 py-2 rounded-lg transition
                   {{ request()->routeIs('dashboard') 
                       ? 'bg-indigo-100 text-indigo-700' 
                       : 'text-gray-600 hover:text-indigo-600 hover:bg-gray-100' }}">
                    Dashboard
                </a>
            </div>
        </div>

        <!-- RIGHT -->
        <div class="hidden sm:flex items-center space-x-4">

            <!-- User Dropdown -->
            <div class="relative">
                <button @click="open = ! open"
                    class="flex items-center space-x-3 bg-gray-100 hover:bg-gray-200 px-3 py-2 rounded-full transition">

                    <!-- Avatar -->
                    <div class="w-8 h-8 rounded-full bg-indigo-500 text-white flex items-center justify-center font-semibold">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>

                    <!-- Name -->
                    <span class="text-sm font-medium text-gray-700">
                        {{ Auth::user()->name }}
                    </span>

                    <!-- Icon -->
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <!-- Dropdown -->
                <div x-show="open"
                     @click.outside="open = false"
                     x-transition
                     class="absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-xl shadow-lg overflow-hidden">

                    <a href="{{ route('profile.edit') }}"
                       class="block px-4 py-2 text-sm text-gray-600 hover:bg-gray-100">
                        Profile
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                            Logout
                        </button>
                    </form>
                </div>
            </div>

        </div>

        <!-- MOBILE BUTTON -->
        <div class="sm:hidden">
            <button @click="open = ! open"
                class="p-2 rounded-md text-gray-500 hover:bg-gray-100">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6h16M4 12h16M4 18h16" />
                    <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

    </div>
</div>

<!-- MOBILE MENU -->
<div x-show="open" x-transition class="sm:hidden bg-white border-t border-gray-200">

    <div class="px-4 py-3 space-y-2">
        <a href="{{ route('dashboard') }}"
           class="block px-3 py-2 rounded-lg text-gray-700 hover:bg-gray-100">
            Dashboard
        </a>
    </div>

    <div class="border-t px-4 py-3">
        <div class="text-sm font-medium text-gray-800">
            {{ Auth::user()->name }}
        </div>
        <div class="text-xs text-gray-500">
            {{ Auth::user()->email }}
        </div>

        <div class="mt-3 space-y-2">
            <a href="{{ route('profile.edit') }}"
               class="block px-3 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">
                Profile
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full text-left px-3 py-2 text-sm text-red-600 hover:bg-red-50 rounded-lg">
                    Logout
                </button>
            </form>
        </div>
    </div>

</div>
```

</nav>
