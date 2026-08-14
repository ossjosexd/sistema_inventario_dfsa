<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Pedido;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index()
    {
        $clientes = Cliente::orderBy('id', 'desc')->paginate(20);
        return view('clientes.index', compact('clientes'));
    }

    public function create()
    {
        $codigoAutomatico = $this->generarCodigoCliente();
        return view('clientes.create', compact('codigoAutomatico'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'tipo_documento' => 'nullable|string|max:10',
            'numero_documento' => 'nullable|string|max:20|unique:clientes,numero_documento',
            'email' => 'nullable|email|max:255',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:500',
        ]);

        $codigo = $this->generarCodigoCliente();

        $cliente = Cliente::create([
            'codigo' => $codigo,
            'nombre' => $request->nombre,
            'tipo_documento' => $request->tipo_documento,
            'numero_documento' => $request->numero_documento,
            'email' => $request->email,
            'telefono' => $request->telefono,
            'direccion' => $request->direccion,
        ]);

        return redirect()->route('clientes.index')
            ->with('success_modal', 'Cliente creado correctamente. Código: ' . $codigo);
    }

    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', compact('cliente'));
    }

    public function update(Request $request, Cliente $cliente)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'tipo_documento' => 'nullable|string|max:10',
            'numero_documento' => 'nullable|string|max:20|unique:clientes,numero_documento,' . $cliente->id,
            'email' => 'nullable|email|max:255',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:500',
        ]);

        $cliente->update([
            'nombre' => $request->nombre,
            'tipo_documento' => $request->tipo_documento,
            'numero_documento' => $request->numero_documento,
            'email' => $request->email,
            'telefono' => $request->telefono,
            'direccion' => $request->direccion,
        ]);

        return redirect()->route('clientes.index')
            ->with('success_modal', 'Cliente actualizado correctamente.');
    }

    public function destroy(Cliente $cliente)
    {
        $tienePedidos = Pedido::where('cliente_id', $cliente->id)->exists();

        if ($tienePedidos) {
            return redirect()->route('clientes.index')
                ->with('error_modal', 'No se puede eliminar este cliente porque está asociado a uno o más pedidos.');
        }

        $cliente->delete();

        return redirect()->route('clientes.index')
            ->with('success_modal', 'Cliente eliminado correctamente.');
    }

    private function generarCodigoCliente()
    {
        $ultimo = Cliente::where('codigo', 'like', 'C-%')
                         ->orderBy('codigo', 'desc')
                         ->first();

        if ($ultimo) {
            preg_match('/C-(\d+)/', $ultimo->codigo, $matches);
            $numero = isset($matches[1]) ? (int)$matches[1] + 1 : 1;
        } else {
            $numero = 1;
        }

        $codigo = 'C-' . str_pad($numero, 4, '0', STR_PAD_LEFT);
        while (Cliente::where('codigo', $codigo)->exists()) {
            $numero++;
            $codigo = 'C-' . str_pad($numero, 4, '0', STR_PAD_LEFT);
        }

        return $codigo;
    }
}