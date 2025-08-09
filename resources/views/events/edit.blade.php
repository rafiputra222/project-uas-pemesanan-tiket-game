<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Event E-Sport
        </h2>
    </x-slot>

    <div class="py-10 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow p-6 rounded-lg">

            <!-- Pesan error -->
            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-100 border border-red-300 text-red-700 rounded">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form edit event -->
            <form action="{{ route('events.update', $event->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Nama Event -->
                <div class="mb-4">
                    <label for="name" class="block font-medium text-sm text-gray-700">Nama Event</label>
                    <input type="text" name="name" id="name" 
                           value="{{ old('name', $event->name) }}"
                           class="form-input w-full mt-1" placeholder="Masukkan nama event" required>
                </div>

                <!-- Tanggal -->
                <div class="mb-4">
                    <label for="date" class="block font-medium text-sm text-gray-700">Tanggal Event</label>
                    <input type="date" name="date" id="date" 
                           value="{{ old('date', $event->date) }}"
                           class="form-input w-full mt-1" required>
                </div>

                <!-- Tombol -->
                <div class="flex justify-end mt-6 gap-2">
                    <a href="{{ route('events.index') }}"
                       class="bg-gray-300 text-gray-800 px-4 py-2 rounded hover:bg-gray-400 transition">
                        Batal
                    </a>
                    <button type="submit"
                            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
