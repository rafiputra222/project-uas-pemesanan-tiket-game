<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>{{ config('app.name', 'Laravel') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-100">
        <div class="min-h-screen">

            <!-- ✅ Navbar -->
            <nav class="bg-white border-b border-gray-200 mb-6">
                <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">
                    <div>
                        <a href="{{ route('dashboard') }}" class="text-lg font-semibold text-gray-800">Dashboard</a>
                    </div>
                    <div class="flex gap-4">
                        <a href="{{ route('matches.index') }}" class="text-gray-700 hover:text-blue-600">Kelola Pertandingan</a>
                        <a href="{{ route('events.index') }}" class="text-gray-700 hover:text-blue-600">Daftar Event</a>
                        <a href="{{ route('profile.edit') }}" class="text-gray-700 hover:text-blue-600">Profil</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-red-600 hover:text-red-800">Logout</button>
                        </form>
                    </div>
                </div>
            </nav>

            <!-- Header section -->
            @if (isset($header))
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Main Content -->
            <main class="px-4">
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
