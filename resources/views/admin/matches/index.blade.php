<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Daftar Pertandingan - Event: {{ $event->name }}
        </h2>
    </x-slot>

    <div class="py-10 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Tombol Tambah -->
        <div class="flex justify-end mb-4">
            <a href="{{ route('matches.create', $event->id) }}"
               class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                + Tambah Pertandingan
            </a>
        </div>

        <!-- Pesan sukses -->
        @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-300 rounded text-green-800">
                {{ session('success') }}
            </div>
        @endif

        <!-- Tabel pertandingan -->
        <div class="overflow-x-auto bg-white p-6 shadow rounded-lg">
            <table class="min-w-full table-auto border border-gray-300 text-sm">
                <thead class="bg-gray-100">
                    <tr class="text-left text-gray-700">
                        <th class="border px-4 py-2">#</th>
                        <th class="border px-4 py-2">Game</th>
                        <th class="border px-4 py-2">Kelas / Rank</th>
                        <th class="border px-4 py-2">Harga Tiket</th>
                        <th class="border px-4 py-2">Team A</th>
                        <th class="border px-4 py-2">Team B</th>
                        <th class="border px-4 py-2">Tanggal</th>
                        <th class="border px-4 py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($matches as $match)
                        <tr>
                            <td class="border px-4 py-2">{{ $loop->iteration }}</td>
                            <td class="border px-4 py-2">{{ $match->game }}</td>
                            <td class="border px-4 py-2">{{ $match->class_name ?? '-' }}</td>
                            <td class="border px-4 py-2">Rp {{ number_format($match->ticket_price, 0, ',', '.') }}</td>
                            <td class="border px-4 py-2">{{ $match->team_a }}</td>
                            <td class="border px-4 py-2">{{ $match->team_b }}</td>
                            <td class="border px-4 py-2">
                                {{ \Carbon\Carbon::parse($match->match_date)->format('d M Y H:i') }}
                            </td>
                            <td class="border px-4 py-2">
                                <div class="flex flex-wrap gap-2">
                                    <!-- Tombol Edit -->
                                    <a href="{{ route('matches.edit', [$event->id, $match->id]) }}"
                                       class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 transition">
                                        Edit
                                    </a>

                                    <!-- Tombol Hapus -->
                                    <form action="{{ route('matches.destroy', [$event->id, $match->id]) }}" method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus pertandingan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-gray-500">
                                Belum ada pertandingan ditambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
