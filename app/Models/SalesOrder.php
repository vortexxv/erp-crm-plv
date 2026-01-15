<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesOrder extends Model
{
    protected $fillable = ['client_id', 'quotation_id', 'due_date', 'status', 'total', 'has_vat'];

    protected $casts = [
        'due_date' => 'date',
        'has_vat' => 'boolean',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function quotation()
    {
        return $this->belongsTo(Quotation::class);
    }

    public function lines()
    {
        return $this->hasMany(SalesOrderLine::class);
    }
}
