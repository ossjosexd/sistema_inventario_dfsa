<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Cliente;

class ClientePolicy
{
    public function delete(User $user, Cliente $cliente)
    {
        return $user->role === 'admin';
    }
}