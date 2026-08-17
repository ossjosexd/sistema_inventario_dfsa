<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Cliente;
use App\Models\Articulo;
use App\Models\CorteOptimizado;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    public function index()
    {
        $pedidos = Pedido::with('cliente', 'articulo')->orderBy('created_at', 'desc')->paginate(20);
        return view('pedidos.index', compact('pedidos'));
    }

    public function create()
    {
        $clientes = Cliente::orderBy('nombre')->get();
        $articulos = Articulo::orderBy('nombre')->get();
        return view('pedidos.create', compact('clientes', 'articulos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'articulo_id' => 'required|exists:articulos,id',
            'largo_solicitado' => 'required|numeric|min:0.01',
            'ancho_solicitado_mm' => 'required|integer|min:1',
            'cantidad_piezas' => 'required|integer|min:1',
            'observaciones' => 'nullable|string',
            'estado' => 'required|in:pendiente,cortado',
        ]);

        $data = [
            'cliente_id' => $request->cliente_id,
            'articulo_id' => $request->articulo_id,
            'largo_solicitado' => $request->largo_solicitado,
            'ancho_solicitado' => $request->ancho_solicitado_mm / 1000,
            'cantidad_piezas' => $request->cantidad_piezas,
            'observaciones' => $request->observaciones,
            'estado' => $request->estado,
        ];

        $pedido = Pedido::create($data);

        return redirect()->route('pedidos.index')
            ->with('success_modal', 'Pedido creado correctamente.');
    }

    public function show(Pedido $pedido)
    {
        return view('pedidos.show', compact('pedido'));
    }

    public function edit(Pedido $pedido)
    {
        $clientes = Cliente::orderBy('nombre')->get();
        $articulos = Articulo::orderBy('nombre')->get();
        return view('pedidos.edit', compact('pedido', 'clientes', 'articulos'));
    }

    public function update(Request $request, Pedido $pedido)
    {
        $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'articulo_id' => 'required|exists:articulos,id',
            'largo_solicitado' => 'required|numeric|min:0.01',
            'ancho_solicitado_mm' => 'required|integer|min:1',
            'cantidad_piezas' => 'required|integer|min:1',
            'observaciones' => 'nullable|string',
            'estado' => 'required|in:pendiente,cortado',
        ]);

        $data = [
            'cliente_id' => $request->cliente_id,
            'articulo_id' => $request->articulo_id,
            'largo_solicitado' => $request->largo_solicitado,
            'ancho_solicitado' => $request->ancho_solicitado_mm / 1000,
            'cantidad_piezas' => $request->cantidad_piezas,
            'observaciones' => $request->observaciones,
            'estado' => $request->estado,
        ];

        $pedido->update($data);

        return redirect()->route('pedidos.index')
            ->with('success_modal', 'Pedido actualizado correctamente.');
    }

    public function destroy(Pedido $pedido)
    {
        // Verifica si el pedido está cortado
        if ($pedido->estado === 'cortado') {
            return redirect()->route('pedidos.index')
                ->with('error_modal', 'No se puede eliminar este pedido porque ya ha sido cortado.');
        }

        // Elimina cortes asociados 
        CorteOptimizado::where('pedido_id', $pedido->id)->delete();

        // Elimina el pedido
        $pedido->delete();

        return redirect()->route('pedidos.index')
            ->with('success_modal', 'Pedido eliminado correctamente.');
    }
}