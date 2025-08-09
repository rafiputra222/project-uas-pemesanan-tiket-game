<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Daftar Event E-Sport
        </h2>
    </x-slot>

    <div class="py-10 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Tombol Tambah Event -->
        <div class="flex justify-end mb-4">
            <a href="{{ route('events.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                + Tambah Event
            </a>
        </div>

        <!-- Pesan sukses -->
        @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-300 rounded text-green-800">
                {{ session('success') }}
            </div>
        @endif

        <!-- Tabel Event -->
        <div class="overflow-x-auto bg-white p-6 shadow rounded-lg">
            <table class="min-w-full table-auto border border-gray-300 text-sm">
                <thead class="bg-gray-100">
                    <tr class="text-left text-gray-700">
                        <th class="border px-4 py-2">#</th>
                        <th class="border px-4 py-2">Nama Event</th>
                        <th class="border px-4 py-2">Tanggal</th>
                        <th class="border px-4 py-2">Jumlah Pertandingan</th>
                        <th class="border px-4 py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($events as $event)
                        <tr>
                            <td class="border px-4 py-2">{{ $loop->iteration }}</td>
                            <td class="border px-4 py-2">{{ $event->name }}</td>
                            <td class="border px-4 py-2">
                                {{ \Carbon\Carbon::parse($event->date)->format('d M Y') }}
                            </td>
                            <td class="border px-4 py-2">
                                {{ $event->matches->count() }} pertandingan
                            </td>
                            <td class="border px-4 py-2">
                                <div class="flex flex-wrap gap-2">
                                    <!-- Lihat Detail Event -->
                                    <a href="{{ route('events.show', $event->id) }}"
                                       class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700 transition">
                                        Detail
                                    </a>

                                    <!-- Tambah Pertandingan -->
                                    <a href="{{ route('matches.create', ['event_id' => $event->id]) }}"
                                       class="bg-indigo-600 text-white px-3 py-1 rounded hover:bg-indigo-700 transition">
                                        + Pertandingan
                                    </a>

                                    <!-- Edit Event -->
                                    <a href="{{ route('events.edit', $event->id) }}"
                                       class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 transition">
                                        Edit
                                    </a>

                                    <!-- Hapus Event -->
                                    <form action="{{ route('events.destroy', $event->id) }}" method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus event ini? Semua pertandingan di dalamnya juga akan terhapus.')">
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
                            <td colspan="5" class="text-center py-4 text-gray-500">
                                Belum ada event ditambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
