<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Loket;
use Illuminate\Auth\Access\Response;

class LoketPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('View Any Loket');
    }

    public function view(User $user, Loket $model): bool
    {
        return $user->can('View Loket');
    }

    public function create(User $user): bool
    {
        return $user->can('Create Loket');
    }

    public function update(User $user, Loket $model): bool
    {
        return $user->can('Update Loket');
    }

    public function delete(User $user, Loket $model): bool
    {
        return $user->can('Delete Loket');
    }

    public function restore(User $user, Loket $model): bool
    {
        return $user->can('Restore Loket');
    }

    public function forceDelete(User $user, Loket $model): bool
    {
        return $user->can('Force Delete Loket');
    }
}