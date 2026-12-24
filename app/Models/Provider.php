<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Provider extends Model
{
    protected $fillable = [
        'name',
        'api_url',
        'api_key',
        'markup_percent',
        'balance',
        'is_active',
    ];
}
