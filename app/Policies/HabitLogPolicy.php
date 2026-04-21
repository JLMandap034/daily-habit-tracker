<?php

namespace App\Policies;

use App\Models\HabitLog;
use App\Models\User;

class HabitLogPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->exists;
    }

    public function view(User $user, HabitLog $habitLog): bool
    {
        return $user->id === $habitLog->user_id;
    }

    public function create(User $user): bool
    {
        return $user->exists;
    }

    public function update(User $user, HabitLog $habitLog): bool
    {
        return $user->id === $habitLog->user_id;
    }

    public function delete(User $user, HabitLog $habitLog): bool
    {
        return $user->id === $habitLog->user_id;
    }

    public function restore(User $user, HabitLog $habitLog): bool
    {
        return $user->id === $habitLog->user_id;
    }

    public function forceDelete(User $user, HabitLog $habitLog): bool
    {
        return $user->id === $habitLog->user_id;
    }
}
