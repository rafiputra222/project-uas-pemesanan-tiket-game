<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    // Kolom yang bisa diisi mass-assignment
    protected $fillable = [
        'name',
        'date',
        'description', // opsional, kalau ingin deskripsi event
        'location'     // opsional, kalau ingin lokasi event
    ];

    /**
     * Relasi: Satu Event punya banyak Match
     */
    public function matches()
    {
        return $this->hasMany(EventMatch::class, 'event_id');
    }
}
