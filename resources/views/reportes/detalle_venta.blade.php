@extends('layouts.ferregest')

@section('contenido')

<h2 class="section-title">
    Información de la Venta
</h2>

<div class="card">

    <div style="
        display:grid;
        grid-template-columns:1fr 1fr;
        gap:20px;
        margin-bottom:30px;
    ">

        <div>
            <label>Cliente</label>
            <input type="text"
                   value="{{ $venta->pedido->usuario->name }}"
                   readonly>
        </div>

        <div>
            <label>Fecha</label>
            <input type="text"
                   value="{{ $venta->created_at->format('d/m/Y') }}"
                   readonly>
        </div>

    </div>

    <table>

        <thead>
            <tr>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Precio</th>
                <th>Subtotal</th>
            </tr>
        </thead>

        <tbody>

            @foreach($venta->pedido->detalles as $detalle)

                <tr>

                    <td>
                        {{ $detalle->producto->nombre }}
                    </td>

                    <td>
                        {{ $detalle->cantidad }}
                    </td>

                    <td>
                        S/. {{ number_format($detalle->precio_unitario,2) }}
                    </td>

                    <td>
                        S/. {{ number_format($detalle->cantidad * $detalle->precio_unitario,2) }}
                    </td>

                </tr>

            @endforeach

        </tbody>

    </table>

    <div style="
        display:flex;
        justify-content:flex-end;
        margin-top:30px;
    ">

        <div style="
            border:2px solid #ff8500;
            border-radius:12px;
            padding:20px;
            min-width:220px;
            background:white;
        ">

            <div style="
                color:#ff8500;
                font-weight:700;
                margin-bottom:10px;
            ">
                Total
            </div>

            <div style="
                font-size:2rem;
                font-weight:900;
                color:#111;
            ">
                S/. {{ number_format($venta->monto,2) }}
            </div>

        </div>

    </div>

    <div style="margin-top:25px;">

        <a href="{{ route('reportes.ventas') }}"
           class="btn-dark">
            ← Volver al reporte
        </a>

    </div>

</div>

@endsection