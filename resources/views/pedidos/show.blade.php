@extends('layouts.ferregest')

@section('contenido')

<h2 class="section-title">
    Detalle del Pedido #{{ $pedido->id }}
</h2>

<div style="
    display:grid;
    grid-template-columns:1fr 320px;
    gap:25px;
    align-items:start;
">

    <div>

        <div class="card" style="margin-bottom:20px;">

            <h3 style="margin-bottom:15px;">
                Información del Pedido
            </h3>

            <p>
                <strong>Fecha:</strong>
                {{ $pedido->created_at->format('d/m/Y H:i') }}
            </p>

            <p>
                <strong>Estado:</strong>
                <span class="badge">
                    {{ ucfirst($pedido->estado) }}
                </span>
            </p>

            @if($pedido->pago)
                <p>
                    <strong>Método de pago:</strong>
                    {{ $pedido->pago->metodo_pago }}
                </p>
            @endif

        </div>

        <div class="card">

            <h3 style="margin-bottom:20px;">
                Productos Comprados
            </h3>

            @foreach($pedido->detalles as $detalle)

                <div style="
                    display:flex;
                    gap:15px;
                    align-items:center;
                    padding:15px 0;
                    border-bottom:1px solid #e5e7eb;
                ">

                    @if($detalle->producto->imagen)

                        <img src="{{ asset('storage/'.$detalle->producto->imagen) }}"
                             style="
                                width:80px;
                                height:80px;
                                object-fit:cover;
                                border-radius:8px;
                             ">

                    @endif

                    <div style="flex:1;">

                        <h4>
                            {{ $detalle->producto->nombre }}
                        </h4>

                        <p style="color:#6b7280;">
                            Cantidad: {{ $detalle->cantidad }}
                        </p>

                        <p style="color:#6b7280;">
                            Precio unitario:
                            S/. {{ number_format($detalle->precio_unitario,2) }}
                        </p>

                    </div>

                    <div style="
                        font-weight:900;
                        color:#ff8500;
                        font-size:1.1rem;
                    ">
                        S/. {{ number_format($detalle->subtotal,2) }}
                    </div>

                </div>

            @endforeach

        </div>

    </div>

    <div class="card">

        @php

            $subtotal = $pedido->total / 1.18;
            $igv = $pedido->total - $subtotal;

        @endphp

        <h3 style="margin-bottom:20px;">
            Resumen
        </h3>

        <div style="
            display:flex;
            justify-content:space-between;
            margin-bottom:12px;
        ">
            <span>Subtotal</span>
            <strong>S/. {{ number_format($subtotal,2) }}</strong>
        </div>

        <div style="
            display:flex;
            justify-content:space-between;
            margin-bottom:12px;
        ">
            <span>IGV (18%)</span>
            <strong>S/. {{ number_format($igv,2) }}</strong>
        </div>

        <div style="
            display:flex;
            justify-content:space-between;
            margin-bottom:12px;
        ">
            <span>Envío</span>
            <strong>Incluido</strong>
        </div>

        <hr style="margin:15px 0;">

        <div style="
            display:flex;
            justify-content:space-between;
            font-size:1.3rem;
            font-weight:900;
        ">
            <span>Total</span>
            <span style="color:#ff8500;">
                S/. {{ number_format($pedido->total,2) }}
            </span>
        </div>

        <a href="{{ route('pedidos.comprobante.pdf', $pedido->id) }}"
   class="btn-primary"
   style="display:block;text-align:center;margin-top:20px;text-decoration:none;">
    Descargar comprobante PDF
</a>

    </div>

</div>

@endsection