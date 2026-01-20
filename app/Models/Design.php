<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Design extends Model
{
    protected $fillable = [
        'shape','length','width','depth',
        'pool_style','water_color','tile_color',
        'stairs','lights','infinity','tile_borders','fountain','jets',
        'surrounding','lighting'
    ];
}


