<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMove extends Model
{
    protected $fillable = ['product_id', 'quantity', 'type', 'reference', 'notes'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
