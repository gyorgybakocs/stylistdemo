<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TagPrefix extends Model
{
    use HasFactory;

    /**
     * @var string
     */
    protected $table = 'tag_prefixes';

    /**
     * @var string[]
     */
    protected $fillable = [
        'prefix',
        'language',
        'prefix_en',
        'type',
    ];

    /**
     * @var array
     */
    protected $hidden = [];

    /**
     * @var array
     */
    protected $casts = [];
}
