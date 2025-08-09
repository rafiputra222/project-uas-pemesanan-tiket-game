<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Event E-Sport
        </h2>
    </x-slot>

    <div class="py-10 max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
        
        <!-- Detail Event -->
        <div class="bg-white shadow p-6 rounded-lg">
            <div class="mb-4">
                <h3 class="text-lg font-semibold text-gray-700">Nama Event:</h3>
                <p class="text-gray-800">{{ $event->name }}</p>
            </div>

            <div class="mb-4">
                <h3 class="text-lg font-semibold text-gray-700">Tanggal:</h3>
                <p class="text-gray-800">{{ \Carbon\Carbon::parse($event->date)->format('d M Y') }}</p>
            </div>
        </div>

        <!-- Daftar Pertandingan -->
        <div class="bg-white shadow p-6 rounded-lg">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-700">Daftar Pertandingan</h3>
                <a href="{{ route('matches.create', ['event_id' => $event->id]) }}"
                   class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition">
                    + Tambah Pertandingan
                </a>
            </div>

            @if ($event->matches->count() > 0)
                <table class="min-w-full table-auto border border-gray-300 text-sm">
                    <thead class="bg-gray-100">
                        <tr class="text-left text-gray-700">
                            <th class="border px-4 py-2">#</th>
                            <th class="border px-4 py-2">Tanggal</th>
                            <th class="border px-4 py-2">Team A</th>
                            <th class="border px-4 py-2">Team B</th>
                            <th class="border px-4 py-2">Game</th>
                            <th class="border px-4 py-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($event->matches as $match)
                            <tr>
                                <td class="border px-4 py-2">{{ $loop->iteration }}</td>
                                <td class="border px-4 py-2">{{ \Carbon\Carbon::parse($match->match_date)->format('d M Y') }}</td>
                                <td class="border px-4 py-2">{{ $match->team_a }}</td>
                                <td class="border px-4 py-2">{{ $match->team_b }}</td>
                                <td class="border px-4 py-2">{{ $match->game }}</td>
                                <td class="border px-4 py-2">
                                    <div class="flex gap-2">
                                        <a href="{{ route('matches.edit', $match->id) }}"
                                           class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 transition">
                                            Edit
                                        </a>
                                        <form action="{{ route('matches.destroy', $match->id) }}" method="POST"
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
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-gray-500 text-sm">Belum ada pertandingan untuk event ini.</p>
            @endif
        </div>

        <!-- Tombol Kembali -->
        <div class="flex justify-end">
            <a href="{{ route('events.index') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                Kembali ke Daftar Event
            </a>
        </div>
    </div>
</x-app-layout>
