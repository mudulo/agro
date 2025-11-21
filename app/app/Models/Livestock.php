<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Livestock extends Model
{
    protected $table = "livestock";

    public $timestamps = true;

    protected $fillable = [
        'type', 'tag_number', 'breed', 'age', 'weight', 'health_status', 'location', 'status'
    ];

    protected $casts = [
        'weight' => 'decimal:2',
        'age' => 'integer',
    ];
}
