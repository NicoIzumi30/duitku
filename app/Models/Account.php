<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'user_id',
        'name',
        'type',
        'balance',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'balance' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the user that owns the account.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the transfers from this account.
     */
    public function transfersFrom()
    {
        return $this->hasMany(Transfer::class, 'from_account_id');
    }

    /**
     * Get the transfers to this account.
     */
    public function transfersTo()
    {
        return $this->hasMany(Transfer::class, 'to_account_id');
    }
}
