<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Survey extends Model
{
    use HasFactory;

    // Define the fields that can be mass-assigned.
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'target_programs',
        'target_year_levels',
        'schema',
        'target_respondents',
        'deadline_at',
        'is_closed',
        'shuffle_questions',
        'collect_respondent_info',
        'status',
        'rejection_reason',
        'is_demo',
    ];

    protected function casts(): array
    {
        return [
            // Cast JSON columns into PHP arrays.
            'target_programs' => 'array',
            'target_year_levels' => 'array',
            'schema' => 'array',
            // Cast specific columns to their respective types.
            'target_respondents' => 'integer',
            'deadline_at' => 'datetime',
            'is_closed' => 'boolean',
            'shuffle_questions' => 'boolean',
            'collect_respondent_info' => 'boolean',
            'is_demo' => 'boolean',
        ];
    }

    // Get the user who created this survey.
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Get all responses submitted for this survey.
    public function responses(): HasMany
    {
        return $this->hasMany(Response::class);
    }

    // Determine if the survey is currently accepting new responses.
    public function isAcceptingResponses(): bool
    {
        // Reject if the survey is not approved or has been manually closed.
        if ($this->status !== 'approved' || $this->is_closed) {
            return false;
        }

        // Reject if the deadline has passed.
        if ($this->deadline_at !== null && $this->deadline_at->isPast()) {
            return false;
        }

        // Reject if the target number of respondents has already been reached.
        if ($this->target_respondents !== null) {
            $responseCount = $this->responses_count ?? $this->responses()->count();

            if ($responseCount >= $this->target_respondents) {
                return false;
            }
        }

        return true;
    }

    // Determine if a specific user is eligible to answer this survey.
    public function isEligibleUser(User $user): bool
    {
        $targetPrograms = $this->target_programs ?? [];
        $targetYearLevels = $this->target_year_levels ?? [];

        // Check if the user's program matches the target or if the survey targets all programs.
        $programMatches = in_array('ALL', $targetPrograms, true)
            || in_array($user->program, $targetPrograms, true);

        // Check if the user's year level matches the target or if the survey targets all year levels.
        $yearLevelMatches = in_array('ALL', $targetYearLevels, true)
            || in_array((int) $user->year_level, array_map('intval', $targetYearLevels), true);

        return $programMatches && $yearLevelMatches;
    }
}
