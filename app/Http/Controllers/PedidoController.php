<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PedidoController extends Controller
{
    public function index()
    {
        $pedidos = Pedido::where('user_id', Auth::id())
            ->whereIn('estado', ['pagado', 'preparando', 'enviado', 'entregado'])
            ->latest()
            ->get();

        return view('pedidos.index', compact('pedidos'));
    }

    public function show($id)
{
    $pedido = Pedido::with(['detalles.producto', 'pago'])
        ->where('user_id', auth()->id())
        ->findOrFail($id);

    return view('pedidos.show', compact('pedido'));
}

public function comprobantePdf($id)
{
    $pedido = Pedido::with([
        'usuario',
        'detalles.producto',
        'pago'
    ])
    ->where('user_id', auth()->id())
    ->findOrFail($id);

    $pdf = Pdf::loadView('pedidos.comprobante_pdf', compact('pedido'));

    return $pdf->download('comprobante-pedido-' . $pedido->id . '.pdf');
}
public function adminIndex()
{
    $pedidos = Pedido::with(['usuario', 'detalles.producto', 'pago'])
        ->whereIn('estado', ['pagado', 'preparando', 'enviado', 'entregado', 'cancelado'])
        ->latest()
        ->get();

    return view('pedidos.admin', compact('pedidos'));
}

public function actualizarEstado(Request $request, $id)
{
    $request->validate([
        'estado' => 'required|in:pagado,preparando,enviado,entregado,cancelado'
    ]);

    $pedido = Pedido::findOrFail($id);
    $pedido->estado = $request->estado;
    $pedido->save();

    return back()->with('success', 'Estado del pedido actualizado correctamente.');
}

public function cancelar($id)
{
    $pedido = Pedido::where('user_id', auth()->id())
        ->whereIn('estado', ['pendiente', 'pagado'])
        ->findOrFail($id);

    $pedido->estado = 'cancelado';
    $pedido->save();

    return redirect()
        ->route('pedidos.index')
        ->with('success', 'Pedido cancelado correctamente.');
}
}