<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventMatch;
use App\Models\MatchTicketClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MatchController extends Controller
{
    public function index()
    {
        $matches = EventMatch::with('event')->latest()->get();
        return view('matches.index', compact('matches'));
    }

    public function create()
    {
        $events = Event::all(); // untuk dropdown pilih event
        return view('matches.create', compact('events'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'game' => 'required|string|max:255',
            'team_a' => 'required|string|max:255',
            'team_b' => 'required|string|max:255',
            'match_date' => 'required|date',
            'image' => 'nullable|image|max:2048',
            'ticket_categories' => 'nullable|array'
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('matches', 'public');
        }

        $match = EventMatch::create([
            'event_id' => $request->event_id,
            'game' => $request->game,
            'team_a' => $request->team_a,
            'team_b' => $request->team_b,
            'match_date' => $request->match_date,
            'image_path' => $imagePath
        ]);

        if ($request->ticket_categories) {
            foreach ($request->ticket_categories as $ticket) {
                if (!empty($ticket['rank']) && !empty($ticket['price'])) {
                    MatchTicketClass::create([
                        'match_id' => $match->id,
                        'rank' => $ticket['rank'],
                        'price' => $ticket['price']
                    ]);
                }
            }
        }

        return redirect()->route('matches.index')->with('success', 'Pertandingan berhasil ditambahkan.');
    }

    public function show(EventMatch $match)
    {
        $ticketClasses = $match->ticketClasses;
        return view('matches.show', compact('match', 'ticketClasses'));
    }

    public function edit(EventMatch $match)
    {
        $events = Event::all();
        $ticketClasses = $match->ticketClasses;
        return view('matches.edit', compact('match', 'events', 'ticketClasses'));
    }

    public function update(Request $request, EventMatch $match)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'game' => 'required|string|max:255',
            'team_a' => 'required|string|max:255',
            'team_b' => 'required|string|max:255',
            'match_date' => 'required|date',
            'image' => 'nullable|image|max:2048',
            'ticket_categories' => 'nullable|array'
        ]);

        if ($request->hasFile('image')) {
            if ($match->image_path) {
                Storage::disk('public')->delete($match->image_path);
            }
            $match->image_path = $request->file('image')->store('matches', 'public');
        }

        $match->update([
            'event_id' => $request->event_id,
            'game' => $request->game,
            'team_a' => $request->team_a,
            'team_b' => $request->team_b,
            'match_date' => $request->match_date,
            'image_path' => $match->image_path
        ]);

        // Hapus tiket lama, lalu buat yang baru
        $match->ticketClasses()->delete();
        if ($request->ticket_categories) {
            foreach ($request->ticket_categories as $ticket) {
                if (!empty($ticket['rank']) && !empty($ticket['price'])) {
                    MatchTicketClass::create([
                        'match_id' => $match->id,
                        'rank' => $ticket['rank'],
                        'price' => $ticket['price']
                    ]);
                }
            }
        }

        return redirect()->route('matches.index')->with('success', 'Pertandingan berhasil diperbarui.');
    }

    public function destroy(EventMatch $match)
    {
        if ($match->image_path) {
            Storage::disk('public')->delete($match->image_path);
        }
        $match->delete();
        return redirect()->route('matches.index')->with('success', 'Pertandingan berhasil dihapus.');
    }
}
