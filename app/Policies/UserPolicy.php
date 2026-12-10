<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    // Allow only administrators to view the list of users.
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['super_admin', 'admin']);
    }

    // Allow administrators to view users, but restrict super admin profiles to their own account.
    public function view(User $user, User $model): bool
    {
        if ($model->role === 'super_admin') {
            return $user->id === $model->id;
        }

        return in_array($user->role, ['super_admin', 'admin']);
    }

    // Allow super admins to update any user, and admins to update regular users only.
    public function update(User $user, User $model): bool
    {
        // Restrict modifications to super admin profiles unless it's their own account.
        if ($model->role === 'super_admin') {
            return $user->id === $model->id;
        }

        // Super admins can update any user.
        if ($user->role === 'super_admin') {
            return true;
        }

        // Admins can only update regular user and student accounts.
        return $user->role === 'admin' && in_array($model->role, ['user', 'student'], true);
    }

    // Allow deletion based on role hierarchy, with super admins protected from deletion.
    public function delete(User $user, User $model): bool
    {
        // Prevent deletion of super admin accounts.
        if ($model->role === 'super_admin') {
            return false;
        }

        // Super admins can delete any non-super-admin user.
        if ($user->role === 'super_admin') {
            return true;
        }

        // Admins can only delete regular user and student accounts.
        return $user->role === 'admin' && in_array($model->role, ['user', 'student'], true);
    }

    // Restrict role changes to super admins acting on non-pending, non-super-admin users.
    public function promoteOrDemote(User $user, User $model): bool
    {
        return $user->role === 'super_admin'
            && $model->role !== 'super_admin'
            && $model->status !== 'pending';
    }
}
