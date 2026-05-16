<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class shortUrlModel extends Model
{
    protected $table = 'urls';
    protected $fillable = [
        'original_url',
        'short_code',
        'clicks',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

}
