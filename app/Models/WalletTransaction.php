<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WalletTransaction extends Model
{
    use HasFactory;

    // Define the fields that can be mass-assigned.
    protected $fillable = [
        'user_id',
        'professor_id',
        'type',
        'amount',
        'description',
    ];

    protected function casts(): array
    {
        return [
            // Cast the amount to an integer and the verification timestamp to a datetime.
            'amount' => 'integer',
            'verified_at' => 'datetime',
        ];
    }

    // Get the user who owns this wallet transaction.
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Get the professor associated with this transaction, if any.
    public function professor(): BelongsTo
    {
        return $this->belongsTo(Professor::class);
    }
}
