<?php

namespace App\Policies;

use App\Models\Habit;
use App\Models\User;

class HabitPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->exists;
    }

    public function view(User $user, Habit $habit): bool
    {
        return $user->id === $habit->user_id;
    }

    public function create(User $user): bool
    {
        return $user->exists;
    }

    public function update(User $user, Habit $habit): bool
    {
        return $user->id === $habit->user_id;
    }

    public function delete(User $user, Habit $habit): bool
    {
        return $user->id === $habit->user_id;
    }

    public function restore(User $user, Habit $habit): bool
    {
        return $user->id === $habit->user_id;
    }

    public function forceDelete(User $user, Habit $habit): bool
    {
        return $user->id === $habit->user_id;
    }
}
