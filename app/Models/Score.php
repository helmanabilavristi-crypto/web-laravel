<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Score extends Model
{
    protected $fillable = [
        'player_name',
        'level',
        'moves',
        'time_seconds',
        'points',
    ];
}