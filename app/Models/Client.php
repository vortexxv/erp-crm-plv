<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'company_name',
        'contact_name',
        'email',
        'phone',
        'address',
        'rc',
        'nif',
        'nis',
        'code_art'
    ];

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }
}

