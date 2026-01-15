<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingOrder extends Model
{
    protected $fillable = ['sales_order_id', 'status', 'due_date'];

    protected $casts = [
        'due_date' => 'date',
    ];

    public function salesOrder()
    {
        return $this->belongsTo(SalesOrder::class);
    }

    public function consumptions()
    {
        return $this->hasMany(MaterialConsumption::class);
    }

    public function expenses()
    {
        return $this->hasMany(PettyCashTransaction::class);
    }
}
