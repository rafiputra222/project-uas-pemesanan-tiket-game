<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MatchEvent extends Model
{
    protected $table = 'match_events';

    protected $fillable = [
        'game',
        'team_a',
        'team_b',
        'match_date',
        'image_path',
        'ticket_categories',
    ];

    protected $casts = [
        'ticket_categories' => 'array', // agar otomatis terkonversi dari/ke array
    ];
}
