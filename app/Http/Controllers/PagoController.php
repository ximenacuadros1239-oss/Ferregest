<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Pago;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Stripe\Stripe;
use Stripe\PaymentIntent;

class PagoController extends Controller
{
    public function checkout($id)
    {
        $pedido = Pedido::with('detalles.producto')->findOrFail($id);

        return view('pagos.checkout', compact('pedido'));
    }

    public function crearIntento($id)
    {
        $pedido = Pedido::findOrFail($id);

        Stripe::setApiKey(config('services.stripe.secret'));

        $intent = PaymentIntent::create([
            'amount' => intval($pedido->total * 100),
            'currency' => 'pen',
            'payment_method_types' => ['card'],
            'metadata' => [
                'pedido_id' => $pedido->id,
            ],
        ]);

        return response()->json([
            'clientSecret' => $intent->client_secret
        ]);
    }

    public function confirmarStripe(Request $request, $id)
{
    $pedido = Pedido::with('detalles.producto')->findOrFail($id);

    // Evita registrar dos veces el mismo pago
    if ($pedido->estado == 'pagado') {
        return response()->json([
            'success' => true,
            'redirect' => route('pedidos.index')
        ]);
    }

    // Verificar stock antes de confirmar
    foreach ($pedido->detalles as $detalle) {
        if ($detalle->producto->stock < $detalle->cantidad) {
            return response()->json([
                'success' => false,
                'message' => 'Stock insuficiente para ' . $detalle->producto->nombre
            ], 400);
        }
    }

    Pago::create([
        'pedido_id' => $pedido->id,
        'metodo_pago' => 'Stripe Test',
        'monto' => $pedido->total,
        'estado' => 'aprobado'
    ]);

    $pedido->estado = 'pagado';
    $pedido->save();

    // Descontar stock
    foreach ($pedido->detalles as $detalle) {
        $producto = $detalle->producto;
        $producto->stock -= $detalle->cantidad;
        if ($producto->stock <= 0) {
            $producto->stock = 0;
            $producto->estado = 'inactivo';
        }
        $producto->save();
    }

    $carrito = \App\Models\Carrito::where('user_id', auth()->id())
        ->where('estado', 'activo')
        ->first();

    if ($carrito) {
        $carrito->estado = 'confirmado';
        $carrito->save();
    }

    $this->notificarTelegram($pedido);

    return response()->json([
        'success' => true,
        'redirect' => route('pedidos.index')
    ]);
}

    private function notificarTelegram($pedido)
{
    $token = config('services.telegram.bot_token');
    $chatId = config('services.telegram.chat_id');

    $mensaje = "🔔 NUEVA VENTA - FERREGEST\n\n"
        . "Pedido: #{$pedido->id}\n"
        . "Cliente: " . ($pedido->usuario->name ?? 'Cliente') . "\n"
        . "Monto: S/. " . number_format($pedido->total, 2) . "\n"
        . "Método: Stripe Test\n"
        . "Estado: Pagado\n"
        . "Fecha: " . now()->format('d/m/Y H:i');

    \Illuminate\Support\Facades\Http::post("https://api.telegram.org/bot{$token}/sendMessage", [
        'chat_id' => $chatId,
        'text' => $mensaje
    ]);
}
}