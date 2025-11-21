<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Farmer extends Model
{
    protected $table = "farmers";

    public $timestamps = true;

    protected $fillable = [
        'name', 'email', 'phone', 'address', 'status', 'specialty'
    ];
}
