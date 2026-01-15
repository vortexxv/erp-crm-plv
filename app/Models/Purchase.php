<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    protected $fillable = [
        'supplier_id',
        'number',
        'date',
        'due_date',
        'total',
        'paid_amount',
        'status',
        'notes',
    ];

    protected $casts = [
        'date' => 'date',
        'due_date' => 'date',
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function lines()
    {
        return $this->hasMany(PurchaseLine::class);
    }

    public function remainingAmount()
    {
        return $this->total - $this->paid_amount;
    }

    public function isPaid()
    {
        return $this->paid_amount >= $this->total;
    }

    public static function generateNumber()
    {
        $year = date('Y');
        $prefix = 'ACH';
        $pattern = $prefix . '-' . $year . '-%';

        $lastDocument = self::where('number', 'like', $pattern)
            ->orderByRaw("CAST(SUBSTRING(number, -3) AS UNSIGNED) DESC")
            ->first();

        $nextNumber = 1;
        if ($lastDocument) {
            preg_match('/(\d{3})$/', $lastDocument->number, $matches);
            if (!empty($matches[1])) {
                $nextNumber = intval($matches[1]) + 1;
            }
        }

        return sprintf('%s-%s-%03d', $prefix, $year, $nextNumber);
    }
}
