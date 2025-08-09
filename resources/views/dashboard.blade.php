<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Admin
        </h2>
    </x-slot>

    <div class="py-10 max-w-4xl mx-auto">
        <div class="bg-white p-6 rounded shadow">
            <h1 class="text-xl font-bold mb-4">Selamat datang di Aplikasi Tiket E-Sport!</h1>

            <div class="space-y-4">
                <a href="{{ route('matches.index') }}" class="block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                    Kelola Pertandingan
                </a>

                <a href="{{ route('events.index') }}" class="block bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">
                    Kelola Event Publik
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
