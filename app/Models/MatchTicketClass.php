<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MatchTicketClass extends Model
{
    use HasFactory;

    protected $fillable = ['match_id', 'rank', 'price'];

    public function match()
    {
        return $this->belongsTo(EventMatch::class, 'match_id');
    }
}
