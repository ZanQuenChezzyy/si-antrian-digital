<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Antrian;
use Illuminate\Auth\Access\Response;

class AntrianPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('View Any Antrian');
    }

    public function view(User $user, Antrian $model): bool
    {
        return $user->can('View Antrian');
    }

    public function create(User $user): bool
    {
        return $user->can('Create Antrian');
    }

    public function update(User $user, Antrian $model): bool
    {
        return $user->can('Update Antrian');
    }

    public function delete(User $user, Antrian $model): bool
    {
        return $user->can('Delete Antrian');
    }

    public function restore(User $user, Antrian $model): bool
    {
        return $user->can('Restore Antrian');
    }

    public function forceDelete(User $user, Antrian $model): bool
    {
        return $user->can('Force Delete Antrian');
    }
}