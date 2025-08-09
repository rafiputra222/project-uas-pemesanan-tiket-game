<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Pertandingan E-Sport
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded shadow-md">
                <form action="{{ route('matches.update', $match->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Game --}}
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Pilih Game</label>
                        <select name="game" class="w-full mt-1 border-gray-300 rounded" required>
                            <option value="">-- Pilih Game --</option>
                            <option value="Mobile Legends" {{ $match->game == 'Mobile Legends' ? 'selected' : '' }}>Mobile Legends</option>
                            <option value="PUBG Mobile" {{ $match->game == 'PUBG Mobile' ? 'selected' : '' }}>PUBG Mobile</option>
                            <option value="Free Fire" {{ $match->game == 'Free Fire' ? 'selected' : '' }}>Free Fire</option>
                        </select>
                    </div>

                    {{-- Tim A --}}
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Team A</label>
                        <input type="text" name="team_a" value="{{ $match->team_a }}"
                            class="form-input w-full mt-1" required>
                    </div>

                    {{-- Tim B --}}
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Team B</label>
                        <input type="text" name="team_b" value="{{ $match->team_b }}"
                            class="form-input w-full mt-1" required>
                    </div>

                    {{-- Tanggal --}}
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Tanggal Pertandingan</label>
                        <input type="date" name="match_date" value="{{ $match->match_date }}"
                            class="form-input w-full mt-1" required>
                    </div>

                    {{-- Gambar --}}
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Gambar Pertandingan (opsional)</label>
                        <input type="file" name="image" class="form-input w-full mt-1">
                        @if ($match->image_path)
                            <img src="{{ asset('storage/' . $match->image_path) }}" alt="Gambar saat ini" class="mt-2 h-32">
                        @endif
                    </div>

                    {{-- Kategori Tiket --}}
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Kategori Tiket (Rank & Harga)</label>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            @foreach ($match->ticket_categories as $i => $category)
                                <div>
                                    <input type="text" name="ticket_categories[{{ $i }}][rank]" value="{{ $category['rank'] }}"
                                        placeholder="Contoh: Epic" class="form-input w-full mb-1" required>
                                    <input type="number" name="ticket_categories[{{ $i }}][price]" value="{{ $category['price'] }}"
                                        placeholder="Harga (Rp)" class="form-input w-full" required>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Submit --}}
                    <div class="flex justify-end">
                        <button type="submit"
                            class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-2 rounded">
                            Update Pertandingan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
