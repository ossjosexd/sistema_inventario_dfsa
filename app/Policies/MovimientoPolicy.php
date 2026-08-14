<?php

namespace App\Policies;

use App\Models\User;
use App\Models\MovimientoInventario;

class MovimientoPolicy
{
    public function update(User $user, MovimientoInventario $movement)
    {
        return $user->role === 'admin';
    }

    public function delete(User $user, MovimientoInventario $movement)
    {
        return $user->role === 'admin';
    }
}