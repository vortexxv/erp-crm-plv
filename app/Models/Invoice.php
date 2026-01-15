<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'client_id',
        'sales_order_id',
        'number',
        'status',
        'total',
        'paid_amount',
        'due_date',
        'has_vat',
        'type',
    ];

    protected $casts = [
        'due_date' => 'date',
        'has_vat' => 'boolean',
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

    public static function generateNumber($type = 'invoice')
    {
        $year = date('Y');
        $prefix = $type === 'delivery_note' ? 'BL' : 'INV';
        $pattern = $prefix . '-' . $year . '-%';

        // Find the highest number used for this year and type
        $lastDocument = self::where('number', 'like', $pattern)
            ->orderByRaw("CAST(SUBSTRING(number, -3) AS UNSIGNED) DESC")
            ->first();

        $nextNumber = 1;
        if ($lastDocument) {
            // Extract the numeric suffix from the last number
            preg_match('/(\d{3})$/', $lastDocument->number, $matches);
            if (!empty($matches[1])) {
                $nextNumber = intval($matches[1]) + 1;
            }
        }

        return sprintf('%s-%s-%03d', $prefix, $year, $nextNumber);
    }
}
