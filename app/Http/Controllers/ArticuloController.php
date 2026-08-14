<?php

namespace App\Http\Controllers;

use App\Models\Articulo;
use App\Models\Rollo;
use Illuminate\Http\Request;

class ArticuloController extends Controller
{
    public function index()
    {
        $articulos = Articulo::orderBy('id', 'desc')->get();
        return view('articulos.index', compact('articulos'));
    }

    public function create()
    {
        return view('articulos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'codigo' => 'required|unique:articulos,codigo',
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'unidad_medida' => 'required|in:m2,m,mm', 
            'precio_unitario' => 'nullable|numeric|min:0',
        ]);

        Articulo::create($request->all());

        return redirect()->route('articulos.index')
            ->with('success_modal', 'Artículo creado correctamente.');
    }

    public function edit(Articulo $articulo)
    {
        return view('articulos.edit', compact('articulo'));
    }

    public function update(Request $request, Articulo $articulo)
    {
        $request->validate([
            'codigo' => 'required|unique:articulos,codigo,' . $articulo->id,
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'unidad_medida' => 'required|in:m2,m,mm', 
            'precio_unitario' => 'nullable|numeric|min:0',
        ]);

        $articulo->update($request->all());

        return redirect()->route('articulos.index')
            ->with('success_modal', 'Artículo actualizado correctamente.');
    }

    public function destroy(Articulo $articulo)
    {
        $tieneRollos = Rollo::where('articulo_id', $articulo->id)->exists();

        if ($tieneRollos) {
            return redirect()->route('articulos.index')
                ->with('error_modal', 'No se puede eliminar este artículo porque está asociado a uno o más rollos.');
        }

        $articulo->delete();

        return redirect()->route('articulos.index')
            ->with('success_modal', 'Artículo eliminado correctamente.');
    }
}