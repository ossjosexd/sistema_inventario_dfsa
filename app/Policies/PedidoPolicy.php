<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Pedido;

class PedidoPolicy
{
    public function delete(User $user, Pedido $pedido)
    {
        // Solo admin puede eliminar, y solo si no está cortado
        return $user->role === 'admin' && $pedido->estado !== 'cortado';
    }

    public function update(User $user, Pedido $pedido)
    {
        return in_array($user->role, ['admin', 'standard']);
    }
}