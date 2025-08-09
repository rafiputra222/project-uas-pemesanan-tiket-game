<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Pertandingan Baru untuk Event: {{ $event->name }}
        </h2>
    </x-slot>

    <div class="py-10 max-w-4xl mx-auto">
        <div class="bg-white p-6 rounded shadow">
            <form action="{{ route('matches.store', $event->id) }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Event ID (hidden) -->
                <input type="hidden" name="event_id" value="{{ $event->id }}">

                <!-- Game -->
                <div class="mb-4">
                    <label class="block font-medium text-sm text-gray-700">Game</label>
                    <select name="game" class="form-select w-full mt-1" required>
                        <option value="Mobile Legends">Mobile Legends</option>
                        <option value="PUBG Mobile">PUBG Mobile</option>
                        <option value="Free Fire">Free Fire</option>
                    </select>
                </div>

                <!-- Team A -->
                <div class="mb-4">
                    <label class="block font-medium text-gray-700">Team A</label>
                    <input type="text" name="team_a" class="form-input w-full mt-1" required>
                </div>

                <!-- Team B -->
                <div class="mb-4">
                    <label class="block font-medium text-gray-700">Team B</label>
                    <input type="text" name="team_b" class="form-input w-full mt-1" required>
                </div>

                <!-- Tanggal & Waktu -->
                <div class="mb-4">
                    <label class="block font-medium text-gray-700">Tanggal & Waktu Pertandingan</label>
                    <input type="datetime-local" name="match_date" class="form-input w-full mt-1" required>
                </div>

                <!-- Gambar -->
                <div class="mb-4">
                    <label class="block font-medium text-gray-700">Upload Gambar</label>
                    <input type="file" name="image" class="form-input w-full mt-1">
                </div>

                <!-- RANK / Kategori Tiket -->
                <div class="mb-4">
                    <label class="block font-medium text-gray-700">Kategori Tiket (Rank & Harga)</label>
                    <div id="ticket-categories" class="space-y-2">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <input type="text" name="ticket_categories[0][rank]" placeholder="Contoh: Epic" class="form-input w-full" />
                            <input type="number" name="ticket_categories[0][price]" placeholder="Harga (Rp)" class="form-input w-full" />
                            <button type="button" onclick="removeCategory(this)" class="bg-red-500 text-white px-2 rounded">Hapus</button>
                        </div>
                    </div>
                    <button type="button" onclick="addCategory()" class="mt-2 bg-green-500 text-white px-3 py-1 rounded">+ Tambah Kategori</button>
                </div>

                <!-- Submit -->
                <div class="flex justify-end">
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                        Simpan Pertandingan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let categoryIndex = 1;

        function addCategory() {
            const container = document.getElementById('ticket-categories');
            const div = document.createElement('div');
            div.classList.add('grid', 'grid-cols-1', 'md:grid-cols-3', 'gap-4');
            div.innerHTML = `
                <input type="text" name="ticket_categories[${categoryIndex}][rank]" placeholder="Rank" class="form-input w-full" />
                <input type="number" name="ticket_categories[${categoryIndex}][price]" placeholder="Harga (Rp)" class="form-input w-full" />
                <button type="button" onclick="removeCategory(this)" class="bg-red-500 text-white px-2 rounded">Hapus</button>
            `;
            container.appendChild(div);
            categoryIndex++;
        }

        function removeCategory(button) {
            button.parentElement.remove();
        }
    </script>
</x-app-layout>
