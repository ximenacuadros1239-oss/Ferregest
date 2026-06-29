@extends('layouts.ferregest')

@section('contenido')

<h2 class="section-title">
    Gestión de Pedidos
</h2>

@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="admin-orders">

    @forelse($pedidos as $pedido)

        @php
            $colorEstado = [
                'pagado' => '#16a34a',
                'preparando' => '#2563eb',
                'enviado' => '#7c3aed',
                'entregado' => '#15803d',
                'cancelado' => '#dc2626',
            ][$pedido->estado] ?? '#6b7280';
        @endphp

        <div class="order-card">

            <div class="order-top">

                <div>
                    <span class="badge">
                        Pedido #{{ $pedido->id }}
                    </span>

                    <h3>
                        {{ $pedido->usuario->name ?? 'Cliente' }}
                    </h3>

                    <p>
                        {{ $pedido->created_at->format('d/m/Y H:i') }}
                    </p>
                </div>

                <div class="order-total">
                    S/. {{ number_format($pedido->total, 2) }}
                </div>

            </div>

            <div class="order-info">

                <div>
                    <strong>Pago</strong>
                    <span>{{ $pedido->pago->metodo_pago ?? 'No registrado' }}</span>
                </div>

                <div>
                    <strong>Estado actual</strong>
                    <span style="color:{{ $colorEstado }};font-weight:900;">
                        {{ ucfirst($pedido->estado) }}
                    </span>
                </div>

                <div>
                    <strong>Productos</strong>
                    <span>{{ $pedido->detalles->count() }} productos</span>
                </div>

            </div>

            <form action="{{ route('admin.pedidos.estado', $pedido->id) }}"
                  method="POST"
                  class="order-form">
                @csrf
                @method('PATCH')

                <label>Cambiar estado</label>

                <select name="estado">
                    <option value="pagado" {{ $pedido->estado == 'pagado' ? 'selected' : '' }}>
                        Pagado
                    </option>

                    <option value="preparando" {{ $pedido->estado == 'preparando' ? 'selected' : '' }}>
                        Preparando
                    </option>

                    <option value="enviado" {{ $pedido->estado == 'enviado' ? 'selected' : '' }}>
                        Enviado
                    </option>

                    <option value="entregado" {{ $pedido->estado == 'entregado' ? 'selected' : '' }}>
                        Entregado
                    </option>

                    <option value="cancelado" {{ $pedido->estado == 'cancelado' ? 'selected' : '' }}>
                        Cancelado
                    </option>
                </select>

                <button type="submit" class="btn-primary">
                    Actualizar
                </button>
            </form>

        </div>

    @empty

        <div class="card" style="text-align:center;padding:40px;">
            No hay pedidos pagados registrados.
        </div>

    @endforelse

</div>

<style>
.admin-orders{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
    gap:22px;
}

.order-card{
    background:white;
    border-radius:16px;
    padding:22px;
    box-shadow:0 4px 14px rgba(0,0,0,.08);
}

.order-top{
    display:flex;
    justify-content:space-between;
    gap:15px;
    align-items:flex-start;
    margin-bottom:18px;
}

.order-top h3{
    margin:10px 0 5px;
    color:#111827;
}

.order-top p{
    color:#6b7280;
    font-size:.9rem;
}

.order-total{
    color:#ff8500;
    font-size:1.4rem;
    font-weight:900;
}

.order-info{
    display:grid;
    gap:10px;
    margin-bottom:18px;
}

.order-info div{
    background:#f9fafb;
    padding:10px;
    border-radius:10px;
}

.order-info strong{
    display:block;
    font-size:.8rem;
    color:#6b7280;
    margin-bottom:4px;
}

.order-form{
    display:grid;
    gap:10px;
}

.order-form select{
    padding:10px;
    border-radius:8px;
    border:1px solid #d1d5db;
}
</style>

@endsection