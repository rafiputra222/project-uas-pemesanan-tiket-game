<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MatchEvent;
use Illuminate\Support\Facades\Storage;

class MatchController extends Controller
{
    /**
     * Tampilkan daftar pertandingan.
     */
    public function index()
    {
        $matches = MatchEvent::latest()->get();
        return view('admin.matches.index', compact('matches'));
    }

    /**
     * Form tambah pertandingan baru.
     */
    public function create()
    {
        return view('admin.matches.create');
    }

    /**
     * Simpan pertandingan baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'game'                  => 'required|string|max:255',
            'team_a'                => 'required|string|max:255',
            'team_b'                => 'required|string|max:255',
            'match_date'            => 'required|date',
            'image'                  => 'nullable|image|mimes:jpg,jpeg,png',
            'ticket_categories'     => 'required|array',
            'ticket_categories.*.rank'  => 'required|string',
            'ticket_categories.*.price' => 'required|numeric',
        ]);

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('matches', 'public')
            : null;

        MatchEvent::create([
            'game'              => $validated['game'],
            'team_a'            => $validated['team_a'],
            'team_b'            => $validated['team_b'],
            'match_date'        => $validated['match_date'],
            'image_path'        => $imagePath,
            'ticket_categories' => json_encode($validated['ticket_categories']),
        ]);

        return redirect()->route('matches.index')->with('success', 'Pertandingan berhasil ditambahkan.');
    }

    /**
     * Detail pertandingan.
     */
    public function show($id)
    {
        $match = MatchEvent::findOrFail($id);
        return view('admin.matches.show', compact('match'));
    }

    /**
     * Form edit pertandingan.
     */
    public function edit($id)
    {
        $match = MatchEvent::findOrFail($id);
        return view('admin.matches.edit', compact('match'));
    }

    /**
     * Update pertandingan.
     */
    public function update(Request $request, $id)
    {
        $match = MatchEvent::findOrFail($id);

        $validated = $request->validate([
            'game'                  => 'required|string|max:255',
            'team_a'                => 'required|string|max:255',
            'team_b'                => 'required|string|max:255',
            'match_date'            => 'required|date',
            'image'                  => 'nullable|image|mimes:jpg,jpeg,png',
            'ticket_categories'     => 'required|array',
            'ticket_categories.*.rank'  => 'required|string',
            'ticket_categories.*.price' => 'required|numeric',
        ]);

        // Ganti gambar jika ada upload baru
        if ($request->hasFile('image')) {
            if ($match->image_path) {
                Storage::disk('public')->delete($match->image_path);
            }
            $match->image_path = $request->file('image')->store('matches', 'public');
        }

        $match->update([
            'game'              => $validated['game'],
            'team_a'            => $validated['team_a'],
            'team_b'            => $validated['team_b'],
            'match_date'        => $validated['match_date'],
            'ticket_categories' => json_encode($validated['ticket_categories']),
            'image_path'        => $match->image_path,
        ]);

        return redirect()->route('matches.index')->with('success', 'Pertandingan berhasil diperbarui.');
    }

    /**
     * Hapus pertandingan.
     */
    public function destroy($id)
    {
        $match = MatchEvent::findOrFail($id);

        if ($match->image_path) {
            Storage::disk('public')->delete($match->image_path);
        }

        $match->delete();

        return redirect()->route('matches.index')->with('success', 'Pertandingan berhasil dihapus.');
    }
}
