<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FaithAim extends Model
{
    protected $table = 'faith_aims';

    protected $fillable = ['aim_name', 'season_name', 'review_on', 'evidence', 'seen', 'weeks', 'review'];

    protected $casts = ['review_on' => 'date', 'seen' => 'boolean'];
}
