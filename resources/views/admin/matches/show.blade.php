<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Pertandingan
        </h2>
    </x-slot>

    <div class="py-10 max-w-4xl mx-auto">
        <div class="bg-white p-6 rounded shadow">
            <!-- Gambar -->
            @if ($match->image_path)
                <div class="mb-4">
                    <img src="{{ asset('storage/' . $match->image_path) }}" alt="Gambar Pertandingan" class="w-full max-h-80 object-cover rounded">
                </div>
            @endif

            <!-- Informasi Utama -->
            <div class="mb-4">
                <h3 class="text-lg font-bold text-gray-800">Game: {{ $match->game }}</h3>
                <p class="text-gray-700 mt-2">Tim A: <strong>{{ $match->team_a }}</strong></p>
                <p class="text-gray-700">Tim B: <strong>{{ $match->team_b }}</strong></p>
                <p class="text-gray-700">Tanggal Pertandingan: <strong>{{ \Carbon\Carbon::parse($match->match_date)->format('d M Y') }}</strong></p>
            </div>

            <!-- Kategori Tiket -->
            <div>
                <h4 class="text-md font-semibold text-gray-800 mb-2">Kategori Tiket & Harga:</h4>
                <ul class="list-disc list-inside">
                    @foreach ($match->ticket_categories as $ticket)
                        <li>{{ $ticket['rank'] }} - Rp{{ number_format($ticket['price'], 0, ',', '.') }}</li>
                    @endforeach
                </ul>
            </div>

            <!-- Kembali -->
            <div class="mt-6">
                <a href="{{ route('matches.index') }}" class="text-blue-600 hover:underline">← Kembali ke Daftar Pertandingan</a>
            </div>
        </div>
    </div>
</x-app-layout>
