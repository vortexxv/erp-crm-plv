<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentTemplate extends Model
{
    protected $fillable = ['name', 'type', 'content', 'is_default', 'settings'];

    protected $casts = [
        'is_default' => 'boolean',
        'settings' => 'array',
    ];
}
