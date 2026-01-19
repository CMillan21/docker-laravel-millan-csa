<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        $query = Producto::query();

        if ($request->filled('id')) {
            $query->where('id', $request->id);
        }

        return Inertia::render('Productos/Index', [
            'productos' => $query->get(),
            'filtroId' => $request->id
        ]);
    }

    public function create()
    {
        return Inertia::render('Productos/Create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'marca' => 'required|string',
            'modelo' => 'required|string',
            'escala' => 'required|string',
            'color' => 'required|string',
            'precio_venta' => 'required|numeric',
        ]);

        Producto::create($data);
        
        return redirect()->route('dashboard')->with('success', 'Producto registrado correctamente');
        
    }

//editar
public function edit(Producto $producto)
{
    return Inertia::render('Productos/Edit', [
        'producto' => $producto
    ]);
}


public function update(Request $request, Producto $producto)
{
    $data = $request->validate([
        'marca' => 'required|string',
        'modelo' => 'required|string',
        'escala' => 'required|string',
        'color' => 'required|string',
        'precio_venta' => 'required|numeric',
    ]);

    $producto->update($data);

    return redirect()->route('dashboard');
}





}
