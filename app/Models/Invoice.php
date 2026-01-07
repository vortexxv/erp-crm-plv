<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = ['client_id', 'sales_order_id', 'number', 'status', 'total', 'paid_amount', 'due_date'];

    protected $casts = [
        'due_date' => 'date',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function salesOrder()
    {
        return $this->belongsTo(SalesOrder::class);
    }

    public function lines()
    {
        return $this->hasMany(InvoiceLine::class);
    }

    public static function generateNumber()
    {
        $year = date('Y');
        $lastInvoice = self::whereYear('created_at', $year)->orderBy('id', 'desc')->first();
        $nextNumber = $lastInvoice ? intval(substr($lastInvoice->number, -3)) + 1 : 1;
        return sprintf('INV-%s-%03d', $year, $nextNumber);
    }
}
