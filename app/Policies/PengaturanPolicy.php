<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Pengaturan;
use Illuminate\Auth\Access\Response;

class PengaturanPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('View Any Pengaturan');
    }

    public function view(User $user, Pengaturan $model): bool
    {
        return $user->can('View Pengaturan');
    }

    public function create(User $user): bool
    {
        return $user->can('Create Pengaturan');
    }

    public function update(User $user, Pengaturan $model): bool
    {
        return $user->can('Update Pengaturan');
    }

    public function delete(User $user, Pengaturan $model): bool
    {
        return $user->can('Delete Pengaturan');
    }

    public function restore(User $user, Pengaturan $model): bool
    {
        return $user->can('Restore Pengaturan');
    }

    public function forceDelete(User $user, Pengaturan $model): bool
    {
        return $user->can('Force Delete Pengaturan');
    }
}