<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PettyCashAccount extends Model
{
    protected $fillable = ['name', 'description', 'initial_balance'];

    public function transactions()
    {
        return $this->hasMany(PettyCashTransaction::class);
    }

    public function getBalanceAttribute()
    {
        $transactions = $this->transactions();
        $income = $transactions->where('type', 'income')->sum('amount');
        $expense = $transactions->where('type', 'expense')->sum('amount');

        return $this->initial_balance + $income - $expense;
    }
}
