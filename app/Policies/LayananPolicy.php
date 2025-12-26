<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Layanan;
use Illuminate\Auth\Access\Response;

class LayananPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('View Any Layanan');
    }

    public function view(User $user, Layanan $model): bool
    {
        return $user->can('View Layanan');
    }

    public function create(User $user): bool
    {
        return $user->can('Create Layanan');
    }

    public function update(User $user, Layanan $model): bool
    {
        return $user->can('Update Layanan');
    }

    public function delete(User $user, Layanan $model): bool
    {
        return $user->can('Delete Layanan');
    }

    public function restore(User $user, Layanan $model): bool
    {
        return $user->can('Restore Layanan');
    }

    public function forceDelete(User $user, Layanan $model): bool
    {
        return $user->can('Force Delete Layanan');
    }
}