<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PettyCashAccount extends Model
{
    protected $fillable = ['name', 'description', 'initial_balance', 'user_id', 'is_personal', 'currency'];

    protected $casts = [
        'is_personal' => 'boolean',
        'initial_balance' => 'decimal:2',
    ];

    public function transactions()
    {
        return $this->hasMany(PettyCashTransaction::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getBalanceAttribute()
    {
        $transactions = $this->transactions();
        $income = $transactions->where('type', 'income')->sum('amount');
        $expense = $transactions->where('type', 'expense')->sum('amount');

        return $this->initial_balance + $income - $expense;
    }

    /**
     * Get balance formatted with currency
     */
    public function getFormattedBalanceAttribute()
    {
        return number_format($this->balance, 2) . ' ' . $this->currency;
    }

    /**
     * Scope for personal accounts
     */
    public function scopePersonal($query)
    {
        return $query->where('is_personal', true);
    }

    /**
     * Scope for general accounts
     */
    public function scopeGeneral($query)
    {
        return $query->where('is_personal', false);
    }
}
