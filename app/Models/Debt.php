<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Debt extends Model
{
    use HasUuids;

    protected $fillable = [
        'user_id',
        'name',
        'amount',
        'creditor',
        'date',
        'due_date',
        'account_id',
        'status',
        'notes',
        'photo',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'date' => 'date',
            'due_date' => 'date',
        ];
    }

    /**
     * Get the user that owns the debt.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the account where the debt money goes.
     */
    public function account()
    {
        return $this->belongsTo(Account::class);
    }
}
