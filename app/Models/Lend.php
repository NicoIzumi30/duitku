<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Lend extends Model
{
    use HasUuids;

    protected $fillable = [
        'user_id',
        'name',
        'amount',
        'borrower',
        'date',
        'source',
        'status',
        'notes',
        'photo',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'date' => 'date',
        ];
    }

    /**
     * Get the user that owns the lend.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
