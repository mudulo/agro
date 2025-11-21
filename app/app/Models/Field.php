<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Field extends Model
{
    protected $table = "fields";

    public $timestamps = true;

    protected $fillable = [
        'name', 'size', 'crop_type', 'status', 'location'
    ];

    protected $casts = [
        'size' => 'decimal:2',
    ];
}
