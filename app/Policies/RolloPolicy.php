<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Rollo;

class RolloPolicy
{
    public function delete(User $user, Rollo $rollo)
    {
        return $user->role === 'admin';
    }

    public function update(User $user, Rollo $rollo)
    {
        return $user->role === 'admin' || $user->role === 'standard';
    }

    public function viewAny(User $user)
    {
        return in_array($user->role, ['admin', 'standard']);
    }
}