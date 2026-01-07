<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Intervention extends Model
{
    protected $fillable = ['sales_order_id', 'date', 'status', 'technician_name', 'address', 'notes'];

    public function salesOrder()
    {
        return $this->belongsTo(SalesOrder::class);
    }
}
