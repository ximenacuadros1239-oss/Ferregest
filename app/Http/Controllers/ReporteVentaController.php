<?php

namespace App\Http\Controllers;

use App\Models\Pago;
use App\Models\Pedido;
use Illuminate\Http\Request;

class ReporteVentaController extends Controller
{
    public function index()
    {
        $ventas = Pago::with('pedido.usuario')
            ->latest()
            ->get();

        $totalVentas = Pago::sum('monto');

        return view('reportes.ventas', compact(
            'ventas',
            'totalVentas'
        ));
    }

    public function show($id)
    {
        $venta = Pago::with([
            'pedido.usuario',
            'pedido.detalles.producto'
        ])->findOrFail($id);

        return view('reportes.detalle_venta', compact('venta'));
    }

    public function actualizarEstado(Request $request, $id)
    {
        $request->validate([
            'estado' => 'required|in:pagado,preparando,enviado,entregado,cancelado'
        ]);

        $pedido = Pedido::findOrFail($id);
        $pedido->estado = $request->estado;
        $pedido->save();

        return redirect()->back()
            ->with('success', 'Estado del pedido actualizado correctamente.');
    }
}