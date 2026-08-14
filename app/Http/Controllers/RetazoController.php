<?php

namespace App\Http\Controllers;

use App\Models\Rollo;
use Illuminate\Http\Request;

class RetazoController extends Controller
{
    public function index()
    {
        $retazos = Rollo::where('tipo_almacen', 'retazo')
                        ->with('articulo')
                        ->orderBy('created_at', 'desc')
                        ->paginate(20);
        return view('retazos.index', compact('retazos'));
    }
}