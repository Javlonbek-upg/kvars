<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** A quote request from the site form (POST /lead). */
class Lead extends Model
{
    protected $fillable = [
        'lang', 'product', 'volume', 'city', 'name', 'company', 'phone', 'regular', 'comment', 'page', 'ip',
    ];

    protected $casts = [
        'regular' => 'boolean',
    ];
}
