<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Response extends Model
{
    use HasFactory;

    // Define the fields that can be mass-assigned.
    protected $fillable = [
        'survey_id',
        'user_id',
        'answers',
    ];

    protected function casts(): array
    {
        return [
            // Cast the JSON answers column into a PHP array.
            'answers' => 'array',
        ];
    }

    // Get the survey that this response belongs to.
    public function survey(): BelongsTo
    {
        return $this->belongsTo(Survey::class);
    }

    // Get the user who submitted this response.
    public function respondent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
