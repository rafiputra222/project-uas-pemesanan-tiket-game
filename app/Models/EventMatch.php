<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventMatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',     // ID Event
        'game',         // Nama game: Mobile Legends, PUBG Mobile, Free Fire
        'team_a',       // Nama tim A
        'team_b',       // Nama tim B
        'match_date',   // Tanggal dan jam pertandingan
        'image_path'    // Path gambar pertandingan
    ];

    /**
     * Relasi: Match milik satu Event
     */
    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    /**
     * Relasi: Satu Match punya banyak kelas tiket
     */
    public function ticketClasses()
    {
        return $this->hasMany(MatchTicketClass::class, 'match_id');
    }
}
