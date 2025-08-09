<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;

class EventController extends Controller
{
    // Menampilkan semua event
    public function index()
    {
        $events = Event::latest()->get();
        return view('events.index', compact('events'));
    }

    // Menampilkan form tambah event
    public function create()
    {
        return view('events.create');
    }

    // Menyimpan event baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'date' => 'required|date',
        ]);

        Event::create($request->only(['name', 'date']));

        return redirect()->route('events.index')->with('success', 'Event berhasil ditambahkan');
    }

    // Menampilkan detail event + daftar match yang dimilikinya
    public function show($id)
    {
        // Ambil event + data pertandingan sekaligus
        $event = Event::with('matches')->findOrFail($id);
        return view('events.show', compact('event'));
    }

    // Menampilkan form edit event
    public function edit($id)
    {
        $event = Event::findOrFail($id);
        return view('events.edit', compact('event'));
    }

    // Mengupdate event
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'date' => 'required|date',
        ]);

        $event = Event::findOrFail($id);
        $event->update($request->only(['name', 'date']));

        return redirect()->route('events.index')->with('success', 'Event berhasil diperbarui');
    }

    // Menghapus event beserta semua match yang terkait
    public function destroy($id)
    {
        $event = Event::findOrFail($id);

        // Hapus semua match milik event ini lewat relasi
        $event->matches()->delete();

        $event->delete();

        return redirect()->route('events.index')->with('success', 'Event berhasil dihapus');
    }
}
