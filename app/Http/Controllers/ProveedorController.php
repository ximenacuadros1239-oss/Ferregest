<?php

namespace App\Http\Controllers;

use App\Models\Proveedor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;

class ProveedorController extends Controller
{
    public function index()
    {
        $proveedores = Proveedor::all();
        return view('proveedores.index', compact('proveedores'));
    }

    public function create()
    {
        return view('proveedores.create');
    }

    public function store(Request $request)
{
    try {
        DB::statement(
            "CALL sp_registrar_proveedor(?, ?, ?, ?, ?)",
            [
                $request->nombre,
                $request->ruc,
                $request->telefono,
                $request->correo,
                $request->direccion
            ]
        );

        return redirect()
            ->route('proveedores.index')
            ->with('success', 'Proveedor registrado correctamente.');

    } catch (QueryException $e) {

        $mensaje = $e->errorInfo[2] ?? $e->getMessage();

        if (str_contains($mensaje, 'El RUC debe tener 11')) {
            $mensaje = 'El RUC debe tener 11 dígitos.';
        } elseif (str_contains($mensaje, 'El RUC debe iniciar')) {
            $mensaje = 'El RUC debe iniciar con 10 o 20.';
        } elseif (str_contains($mensaje, 'El teléfono debe tener')) {
            $mensaje = 'El teléfono debe tener 9 dígitos e iniciar con 9.';
        } else {
            $mensaje = 'No se pudo registrar el proveedor. Verifique los datos.';
        }

        return back()
            ->withInput()
            ->with('error', $mensaje);
    }
}

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $proveedor = Proveedor::findOrFail($id);
        return view('proveedores.edit', compact('proveedor'));
    }

    public function update(Request $request, string $id)
    {
        $proveedor = Proveedor::findOrFail($id);

        $proveedor->update($request->all());

        return redirect()->route('proveedores.index')
            ->with('success', 'Proveedor actualizado correctamente');
    }

    public function destroy(string $id)
    {
        $proveedor = Proveedor::findOrFail($id);

        $proveedor->delete();

        return redirect()->route('proveedores.index')
            ->with('success', 'Proveedor eliminado correctamente');
    }
}