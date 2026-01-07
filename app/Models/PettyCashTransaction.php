<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PettyCashTransaction extends Model
{
    protected $fillable = [
        'petty_cash_account_id',
        'sales_order_id',
        'manufacturing_order_id',
        'amount',
        'type',
        'description',
        'category',
        'date',
        'user_id'
    ];

    public function account()
    {
        return $this->belongsTo(PettyCashAccount::class, 'petty_cash_account_id');
    }

    public function salesOrder()
    {
        return $this->belongsTo(SalesOrder::class);
    }

    public function manufacturingOrder()
    {
        return $this->belongsTo(ManufacturingOrder::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
