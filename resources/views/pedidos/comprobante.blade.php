@extends('layouts.ferregest')

@section('contenido')

<div style="
    max-width:900px;
    margin:auto;
    background:white;
    border:1px solid #d1d5db;
    padding:30px;
">

    <div style="
        display:flex;
        justify-content:space-between;
        border-bottom:2px solid #111827;
        padding-bottom:15px;
        margin-bottom:20px;
    ">

        <div>
            <h2 style="margin-bottom:5px;">
                FERRE<span style="color:#ff8500;">GEST</span>
            </h2>

            <p>Ferretería y Materiales de Construcción</p>
            <p>RUC: 20481234567</p>
            <p>Arequipa - Perú</p>
        </div>

        <div style="
            border:2px solid #111827;
            padding:15px;
            text-align:center;
            min-width:220px;
        ">
            <h3>COMPROBANTE</h3>

            <strong>
                N° {{ str_pad($pedido->id, 6, '0', STR_PAD_LEFT) }}
            </strong>
        </div>

    </div>

    <div style="
        display:grid;
        grid-template-columns:1fr 1fr;
        gap:15px;
        margin-bottom:25px;
    ">

        <div>
            <strong>Cliente:</strong>
            {{ $pedido->usuario->name }}
        </div>

        <div>
            <strong>Fecha:</strong>
            {{ $pedido->created_at->format('d/m/Y H:i') }}
        </div>

        <div>
            <strong>Estado:</strong>
            {{ ucfirst($pedido->estado) }}
        </div>

        <div>
            <strong>Método de Pago:</strong>
            {{ $pedido->pago->metodo_pago ?? 'No registrado' }}
        </div>

    </div>

    <table style="
        width:100%;
        border-collapse:collapse;
        margin-bottom:25px;
    ">

        <thead>

            <tr style="background:#f3f4f6;">

                <th style="border:1px solid #d1d5db;padding:10px;">
                    Cant.
                </th>

                <th style="border:1px solid #d1d5db;padding:10px;">
                    Producto
                </th>

                <th style="border:1px solid #d1d5db;padding:10px;">
                    Precio
                </th>

                <th style="border:1px solid #d1d5db;padding:10px;">
                    Subtotal
                </th>

            </tr>

        </thead>

        <tbody>

            @foreach($pedido->detalles as $detalle)

                <tr>

                    <td style="border:1px solid #d1d5db;padding:10px;text-align:center;">
                        {{ $detalle->cantidad }}
                    </td>

                    <td style="border:1px solid #d1d5db;padding:10px;">
                        {{ $detalle->producto->nombre }}
                    </td>

                    <td style="border:1px solid #d1d5db;padding:10px;">
                        S/. {{ number_format($detalle->precio_unitario,2) }}
                    </td>

                    <td style="border:1px solid #d1d5db;padding:10px;">
                        S/. {{ number_format($detalle->subtotal,2) }}
                    </td>

                </tr>

            @endforeach

        </tbody>

    </table>

    @php
        $subtotal = $pedido->total / 1.18;
        $igv = $pedido->total - $subtotal;
    @endphp

    <div style="
        width:320px;
        margin-left:auto;
    ">

        <div style="
            display:flex;
            justify-content:space-between;
            margin-bottom:8px;
        ">
            <span>Subtotal:</span>
            <strong>S/. {{ number_format($subtotal,2) }}</strong>
        </div>

        <div style="
            display:flex;
            justify-content:space-between;
            margin-bottom:8px;
        ">
            <span>IGV (18%):</span>
            <strong>S/. {{ number_format($igv,2) }}</strong>
        </div>

        <div style="
            display:flex;
            justify-content:space-between;
            margin-bottom:8px;
        ">
            <span>Total:</span>

            <strong style="
                color:#ff8500;
                font-size:1.3rem;
            ">
                S/. {{ number_format($pedido->total,2) }}
            </strong>
        </div>

    </div>

    <div style="
        text-align:center;
        margin-top:40px;
        color:#6b7280;
    ">
        Gracias por su compra en FerreGest
    </div>

</div>

@endsection