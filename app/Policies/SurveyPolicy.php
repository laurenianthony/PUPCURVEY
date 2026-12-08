<?php

namespace App\Policies;

use App\Models\Survey;
use App\Models\User;

class SurveyPolicy
{
    public function close(User $user, Survey $survey): bool
    {
        return $this->isAdministrator($user) || $survey->user_id === $user->id;
    }

    public function delete(User $user, Survey $survey): bool
    {
        if (! $this->isAdministrator($user) && $survey->user_id !== $user->id) {
            return false;
        }

        return ! $survey->responses()->exists();
    }

    private function isAdministrator(User $user): bool
    {
        return in_array($user->role, ['super_admin', 'admin'], true);
    }
}
