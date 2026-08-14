<?php

namespace App\Exports;

use App\Models\MovimientoInventario;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Illuminate\Http\Request;

class MovimientosExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function collection()
    {
        $query = MovimientoInventario::with(['rollo.articulo', 'user', 'pedido.cliente', 'cliente']);
        if ($this->request->filled('tipo')) {
            $query->where('tipo_movimiento', $this->request->tipo);
        }
        if ($this->request->filled('fecha_desde')) {
            $query->whereDate('created_at', '>=', $this->request->fecha_desde);
        }
        if ($this->request->filled('fecha_hasta')) {
            $query->whereDate('created_at', '<=', $this->request->fecha_hasta);
        }
        if ($this->request->filled('cliente_id')) {
            $query->whereHas('pedido', function($q) use ($request) {
                $q->where('cliente_id', $this->request->cliente_id);
            })->orWhere('cliente_id', $this->request->cliente_id);
        }
        if ($this->request->filled('articulo_id')) {
            $query->whereHas('rollo.articulo', function($q) use ($request) {
                $q->where('id', $this->request->articulo_id);
            });
        }
        return $query->orderBy('created_at', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'Fecha',
            'Tipo',
            'Producto',
            'Rollo',
            'Cantidad (m²)',
            'Usuario',
            'Cliente',
            'Observaciones'
        ];
    }

    public function map($movement): array
    {
        $cliente = null;
        if ($movement->cliente) {
            $cliente = $movement->cliente->nombre;
        } elseif ($movement->pedido && $movement->pedido->cliente) {
            $cliente = $movement->pedido->cliente->nombre;
        }

        return [
            $movement->created_at->format('d/m/Y H:i'),
            ucfirst($movement->tipo_movimiento),
            $movement->rollo->articulo->nombre ?? 'N/A',
            $movement->rollo->codigo ?? 'N/A',
            number_format($movement->cantidad, 2),
            $movement->user->name ?? 'N/A',
            $cliente ?? 'N/A',
            $movement->observaciones ?? '',
        ];
    }
}