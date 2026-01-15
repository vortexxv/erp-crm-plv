<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quotation extends Model
{
    protected $fillable = ['client_id', 'valid_until', 'status', 'total', 'has_vat'];

    protected $casts = [
        'valid_until' => 'date',
        'has_vat' => 'boolean',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function lines()
    {
        return $this->hasMany(QuotationLine::class);
    }
}
