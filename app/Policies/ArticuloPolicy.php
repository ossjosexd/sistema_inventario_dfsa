<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Articulo;

class ArticuloPolicy
{
    public function delete(User $user, Articulo $articulo)
    {
        return $user->role === 'admin';
    }
}