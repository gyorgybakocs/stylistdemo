<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PersonaSetting extends Model
{
    protected $fillable = [
        'user_id',
        'gender',
        'age',
        'body_type',
        'height_cm',
        'occupation',
        'lifestyle',
        'preferred_style',
        'favorite_colors',
        'avoid_things',
        'open_to_change',
        'brands_or_icons',
        'impressing_who',
        'tone',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
