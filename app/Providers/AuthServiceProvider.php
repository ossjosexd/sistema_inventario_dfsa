<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use App\Models\Rollo;
use App\Models\Pedido;
use App\Models\Articulo;
use App\Models\Cliente;
use App\Models\MovimientoInventario;
use App\Models\User;
use App\Policies\RolloPolicy;
use App\Policies\PedidoPolicy;
use App\Policies\ArticuloPolicy;
use App\Policies\ClientePolicy;
use App\Policies\MovimientoPolicy;
use App\Policies\UserPolicy;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        User::class => UserPolicy::class,
        Rollo::class => RolloPolicy::class,
        Pedido::class => PedidoPolicy::class,
        Articulo::class => ArticuloPolicy::class,
        Cliente::class => ClientePolicy::class,
        MovimientoInventario::class => MovimientoPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}