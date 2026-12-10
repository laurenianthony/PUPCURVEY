<?php

namespace App\Policies;

use App\Models\Survey;
use App\Models\User;

class SurveyPolicy
{
    // Allow administrators or the survey creator to close or reopen a survey.
    public function close(User $user, Survey $survey): bool
    {
        return $this->isAdministrator($user) || $survey->user_id === $user->id;
    }

    // Allow deletion only if the user is an administrator or the creator, and no responses exist.
    public function delete(User $user, Survey $survey): bool
    {
        // Deny access if the user is neither an administrator nor the survey creator.
        if (! $this->isAdministrator($user) && $survey->user_id !== $user->id) {
            return false;
        }

        // Prevent deletion if the survey has existing responses.
        return ! $survey->responses()->exists();
    }

    // Check if the user has an administrative role.
    private function isAdministrator(User $user): bool
    {
        return in_array($user->role, ['super_admin', 'admin'], true);
    }
}
