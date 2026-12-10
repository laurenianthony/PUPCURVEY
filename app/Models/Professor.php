<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Professor extends Model
{
    use HasFactory;

    // Define the fields that can be mass-assigned.
    protected $fillable = [
        'user_id',
        'name',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            // Cast the is_active flag to a boolean.
            'is_active' => 'boolean',
        ];
    }

    // Get all wallet transactions associated with this professor.
    public function walletTransactions(): HasMany
    {
        return $this->hasMany(WalletTransaction::class);
    }

    // Get the user account associated with this professor.
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
