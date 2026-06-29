<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Proveedor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;

class ProductoController extends Controller
{
    public function index(Request $request){
        $categorias = Categoria::all();
        
        $productos = Producto::with(['categoria', 'proveedor']);
        
        if ($request->filled('buscar')){
            $productos->where('nombre', 'like', '%' . $request->buscar . '%');
        }
        if ($request->filled('categoria_id')) {
            $productos->where('categoria_id', $request->categoria_id);
        }
        
        $productos = $productos->where('estado', 'activo')->get();
        
        $carrito = null;
        
        if (auth()->check() && auth()->user()->role_id == 3) {
            $carrito = \App\Models\Carrito::with('detalles.producto')
                ->where('user_id', auth()->id())
                ->where('estado', 'activo')
                ->first();
        }
        
        return view('productos.index', compact(
            'productos',
            'categorias',
            'carrito'
        ));
        
    }

    public function create()
    {
        $categorias = Categoria::all();
        $proveedores = Proveedor::all();

        return view('productos.create', compact('categorias', 'proveedores'));
    }

    public function store(Request $request)
{
    try {

    $rutaImagen = null;

    if ($request->hasFile('imagen')) {
        $rutaImagen = $request->file('imagen')->store('productos', 'public');
    }

    DB::statement("CALL sp_registrar_producto(?, ?, ?, ?, ?, ?, ?)", [
        $request->categoria_id,
        $request->proveedor_id,
        $request->nombre,
        $request->descripcion,
        $request->precio,
        $request->stock,
        $rutaImagen
    ]);

    return redirect()
        ->route('productos.index')
        ->with('success', 'Producto registrado correctamente.');

} catch (QueryException $e) {

    $mensaje = $e->errorInfo[2] ?? $e->getMessage();

    if (str_contains($mensaje, 'El proveedor no existe')) {
        $mensaje = 'El proveedor no existe.';
    } elseif (str_contains($mensaje, 'La categoría no existe')) {
        $mensaje = 'La categoría no existe.';
    } elseif (str_contains($mensaje, 'El precio debe ser mayor')) {
        $mensaje = 'El precio debe ser mayor a cero.';
    } elseif (str_contains($mensaje, 'El stock no puede ser negativo')) {
        $mensaje = 'El stock no puede ser negativo.';
    } else {
        $mensaje = 'No se pudo registrar el producto. Verifique los datos ingresados.';
    }

    return back()
        ->withInput()
        ->with('error', $mensaje);
}
}

    public function show(Producto $producto){
        $producto->load(['categoria', 'proveedor']);
        
        $productosRelacionados = Producto::with('categoria')
        ->where('id', '!=', $producto->id)
        ->where('estado', 'activo')
        ->latest()
        ->take(4)
        ->get();
        return view('productos.show', compact('producto', 'productosRelacionados'));
    }

    public function edit(string $id)
    {
        $producto = Producto::findOrFail($id);
        $categorias = Categoria::all();
        $proveedores = Proveedor::all();

        return view('productos.edit', compact(
            'producto',
            'categorias',
            'proveedores'
        ));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nombre' => 'required',
            'precio' => 'required|numeric',
            'stock' => 'required|integer',
            'categoria_id' => 'required',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $producto = Producto::findOrFail($id);

        $datos = $request->all();

        if ($request->hasFile('imagen')) {
            if ($producto->imagen) {
                Storage::disk('public')->delete($producto->imagen);
            }

            $datos['imagen'] = $request->file('imagen')->store('productos', 'public');
        }

        $producto->update($datos);

        return redirect()->route('productos.index')
            ->with('success', 'Producto actualizado correctamente');
    }

    public function destroy(string $id)
    {
        $producto = Producto::findOrFail($id);

        if ($producto->imagen) {
            Storage::disk('public')->delete($producto->imagen);
        }

        $producto->delete();

        return redirect()->route('productos.index')
            ->with('success', 'Producto eliminado correctamente');
    }
}