@extends('layouts.ferregest')

@section('contenido')

<h2 class="section-title">
    Reporte de Ventas
</h2>

@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

<div style="display:flex;gap:20px;margin-bottom:25px;">

    <div class="card" style="min-width:280px;">

        <div style="color:#6b7280;font-size:.9rem;margin-bottom:10px;">
            Total Vendido
        </div>

        <div class="price">
            S/. {{ number_format($totalVentas, 2) }}
        </div>

    </div>

</div>

<div class="card">

    <table>

        <thead>
            <tr>
                <th>ID Pago</th>
                <th>Pedido</th>
                <th>Cliente</th>
                <th>Método</th>
                <th>Monto</th>
                <th>Pago</th>
                <th>Estado Pedido</th>
                <th>Fecha</th>
            </tr>
        </thead>

        <tbody>

            @forelse($ventas as $venta)

                <tr>

                    <td>
                        <a href="{{ route('reportes.ventas.show', $venta->id) }}">
                            #{{ $venta->id }}
                        </a>
                    </td>

                    <td>
                        #{{ $venta->pedido_id }}
                    </td>

                    <td>
                        {{ $venta->pedido->usuario->name ?? 'Cliente' }}
                    </td>

                    <td>
                        {{ $venta->metodo_pago }}
                    </td>

                    <td style="font-weight:700;color:#ff8500;">
                        S/. {{ number_format($venta->monto, 2) }}
                    </td>

                    <td>
                        <span class="badge">
                            {{ ucfirst($venta->estado) }}
                        </span>
                    </td>

                    <td>
                        @if($venta->pedido)

                            <form action="{{ route('reportes.ventas.estado', $venta->pedido->id) }}"
                                  method="POST">
                                @csrf
                                @method('PATCH')

                                <select name="estado"
                                        onchange="this.form.submit()"
                                        style="padding:8px;border-radius:8px;border:1px solid #d1d5db;">

                                    <option value="pagado" {{ $venta->pedido->estado == 'pagado' ? 'selected' : '' }}>
                                        Pagado
                                    </option>

                                    <option value="preparando" {{ $venta->pedido->estado == 'preparando' ? 'selected' : '' }}>
                                        Preparando
                                    </option>

                                    <option value="enviado" {{ $venta->pedido->estado == 'enviado' ? 'selected' : '' }}>
                                        Enviado
                                    </option>

                                    <option value="entregado" {{ $venta->pedido->estado == 'entregado' ? 'selected' : '' }}>
                                        Entregado
                                    </option>

                                    <option value="cancelado" {{ $venta->pedido->estado == 'cancelado' ? 'selected' : '' }}>
                                        Cancelado
                                    </option>

                                </select>

                            </form>

                        @else
                            -
                        @endif
                    </td>

                    <td>
                        {{ $venta->created_at->format('d/m/Y H:i') }}
                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="8" style="text-align:center;">
                        No existen ventas registradas.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</div>

@endsection