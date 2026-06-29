<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Producto;
use App\Models\Pedido;
use App\Models\PedidoDetalle;
use App\Models\Pago;
use Illuminate\Support\Facades\Auth;

class VendedorController extends Controller
{
    public function index()
    {
        $vendedores = User::where('role_id', 2)->get();

        return view('vendedores.index', compact('vendedores'));
    }

    public function create()
    {
        return view('vendedores.create');
    }

    public function store(Request $request)
{
    $request->validate(
    [
        'name' => 'required|string|max:255',
        'documento' => 'required|string|max:20',
        'email' => [
            'required',
            'email',
            'unique:users,email',
            'regex:/^[A-Za-z0-9._%+-]+@ferregest\.com$/'
        ],
        'password' => 'required|min:8',
        'role_id' => 'required|in:1,2',
    ],
    [
        'email.regex' => 'El correo del personal debe pertenecer al dominio @ferregest.com.',
    ]
);

    $user = User::create([
        'name' => $request->name,
        'documento' => $request->documento,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role_id' => $request->role_id,
    ]);

    $user->codigo_empleado = 'EMP-' . str_pad($user->id, 4, '0', STR_PAD_LEFT);
    $user->save();

    return redirect()->route('vendedores.index')
        ->with('success', 'Personal registrado correctamente.');
}

    public function edit($id)
    {
        $vendedor = User::where('role_id', 2)->findOrFail($id);

        return view('vendedores.edit', compact('vendedor'));
    }

    public function update(Request $request, $id)
    {
        $vendedor = User::where('role_id', 2)->findOrFail($id);

        $request->validate(
    [
        'name' => 'required|string|max:255',
        'email' => [
            'required',
            'email',
            'unique:users,email,' . $vendedor->id,
            'regex:/^[A-Za-z0-9._%+-]+@ferregest\.com$/'
        ],
        'password' => 'nullable|min:8',
    ],
    [
        'email.regex' => 'El correo del personal debe pertenecer al dominio @ferregest.com.',
    ]
);

        $vendedor->name = $request->name;
        $vendedor->email = $request->email;

        if ($request->filled('password')) {
            $vendedor->password = Hash::make($request->password);
        }

        $vendedor->save();

        return redirect()->route('vendedores.index')
            ->with('success', 'Vendedor actualizado correctamente.');
    }

    public function destroy($id)
    {
        $vendedor = User::where('role_id', 2)->findOrFail($id);
        $vendedor->delete();

        return redirect()->route('vendedores.index')
            ->with('success', 'Vendedor eliminado correctamente.');
    }

    public function createVenta()
{
    $productos = Producto::with('categoria')
        ->where('estado', 'activo')
        ->where('stock', '>', 0)
        ->get();

    $categorias = \App\Models\Categoria::all();

    $clientes = User::where('role_id', 3)->get();

    return view('vendedores.ventas.create', compact(
        'productos',
        'categorias',
        'clientes'
    ));
}

public function storeVenta(Request $request)
{
    $request->validate([
        'productos' => 'required|array|min:1',
        'productos.*.id' => 'required|exists:productos,id',
        'productos.*.cantidad' => 'required|integer|min:1',
        'metodo_pago' => 'required|string',
    ]);

    $clientePresencial = User::firstOrCreate(
        ['email' => 'cliente.presencial@ferregest.com'],
        [
            'name' => 'Cliente Presencial',
            'password' => Hash::make('cliente12345'),
            'role_id' => 3
        ]
    );

    $subtotalGeneral = 0;
    $productosVenta = [];

    foreach ($request->productos as $item) {
        $producto = Producto::findOrFail($item['id']);
        $cantidad = (int) $item['cantidad'];

        if ($cantidad > $producto->stock) {
            return back()->with('error', 'No hay stock suficiente para ' . $producto->nombre);
        }

        $subtotal = $producto->precio * $cantidad;
        $subtotalGeneral += $subtotal;

        $productosVenta[] = [
            'producto' => $producto,
            'cantidad' => $cantidad,
            'subtotal' => $subtotal,
        ];
    }

    $igv = $subtotalGeneral * 0.18;
    $envio = 0;
    $total = $subtotalGeneral + $igv + $envio;

    $pedido = Pedido::create([
        'user_id' => $clientePresencial->id,
        'subtotal' => $subtotalGeneral,
        'igv' => $igv,
        'envio' => $envio,
        'total' => $total,
        'estado' => 'pagado',
    ]);

    foreach ($productosVenta as $item) {
        PedidoDetalle::create([
            'pedido_id' => $pedido->id,
            'producto_id' => $item['producto']->id,
            'cantidad' => $item['cantidad'],
            'precio_unitario' => $item['producto']->precio,
            'subtotal' => $item['subtotal'],
        ]);

        $item['producto']->stock -= $item['cantidad'];
        if ($item['producto']->stock <= 0) {
            $item['producto']->stock = 0;
            $item['producto']->estado = 'inactivo';
        }
        $item['producto']->save();
    }

    Pago::create([
        'pedido_id' => $pedido->id,
        'metodo_pago' => $request->metodo_pago,
        'monto' => $total,
        'estado' => 'aprobado',
    ]);

    return redirect()->route('dashboard')
        ->with('success', 'Venta presencial registrada correctamente.');
}
}