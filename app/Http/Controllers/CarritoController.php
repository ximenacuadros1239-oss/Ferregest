<?php

namespace App\Http\Controllers;

use App\Models\Carrito;
use App\Models\CarritoDetalle;
use App\Models\Producto;
use App\Models\Pedido;
use App\Models\PedidoDetalle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CarritoController extends Controller
{
    public function index()
    {
        $carrito = Carrito::where('user_id', Auth::id())
            ->where('estado', 'activo')
            ->first();

        return view('carrito.index', compact('carrito'));
    }

    public function agregar(Request $request, $id)
{
    $producto = Producto::findOrFail($id);

    $cantidad = (int) $request->cantidad;

    if ($cantidad < 1) {
        $cantidad = 1;
    }

    if ($cantidad > $producto->stock) {
        $cantidad = $producto->stock;
    }

    $carrito = Carrito::firstOrCreate([
        'user_id' => Auth::id(),
        'estado' => 'activo'
    ]);

    $detalle = CarritoDetalle::where('carrito_id', $carrito->id)
        ->where('producto_id', $producto->id)
        ->first();

    if ($detalle) {
        $nuevaCantidad = $detalle->cantidad + $cantidad;

        if ($nuevaCantidad > $producto->stock) {
            $nuevaCantidad = $producto->stock;
        }

        $detalle->cantidad = $nuevaCantidad;
        $detalle->save();
    } else {
        CarritoDetalle::create([
            'carrito_id' => $carrito->id,
            'producto_id' => $producto->id,
            'cantidad' => $cantidad,
            'precio_unitario' => $producto->precio
        ]);
    }

    if ($request->accion == 'ir_carrito') {
        return redirect()->route('carrito.index');
    }

    return redirect()->route('productos.index')
        ->with('success', 'Producto agregado al carrito');
}

    public function eliminar($id)
    {
        $detalle = CarritoDetalle::findOrFail($id);
        $detalle->delete();

        return redirect()->back()
            ->with('success', 'Producto eliminado');
    }

    public function confirmar()
    {
        $carrito = Carrito::where('user_id', Auth::id())
            ->where('estado', 'activo')
            ->firstOrFail();

        $subtotal = 0;

foreach ($carrito->detalles as $detalle) {
    $subtotal += $detalle->cantidad * $detalle->precio_unitario;
}

$igv = $subtotal * 0.18;
$envio = $subtotal >= 90 ? 0 : 20;
$total = $subtotal + $igv + $envio;

$pedido = Pedido::create([
    'user_id' => Auth::id(),
    'subtotal' => $subtotal,
    'igv' => $igv,
    'envio' => $envio,
    'total' => $total,
    'estado' => 'pendiente',
]);

        foreach ($carrito->detalles as $detalle) {
            PedidoDetalle::create([
                'pedido_id' => $pedido->id,
                'producto_id' => $detalle->producto_id,
                'cantidad' => $detalle->cantidad,
                'precio_unitario' => $detalle->precio_unitario,
                'subtotal' => $detalle->cantidad * $detalle->precio_unitario,
            ]);
        }

        return redirect()->route('pagos.checkout', $pedido->id);
    }
    public function sumar($id)
{
    $detalle = CarritoDetalle::findOrFail($id);
    $producto = $detalle->producto;

    if ($detalle->cantidad < $producto->stock) {
        $detalle->cantidad += 1;
        $detalle->save();
    }

    return back();
}

public function restar($id)
{
    $detalle = CarritoDetalle::findOrFail($id);

    if ($detalle->cantidad > 1) {
        $detalle->cantidad -= 1;
        $detalle->save();
    }

    return back();
}
}