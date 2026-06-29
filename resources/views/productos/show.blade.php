@extends('layouts.ferregest')

@section('contenido')

<div class="card">

    <div style="
        display:grid;
        grid-template-columns: 45% 55%;
        gap:35px;
        align-items:center;
    ">

        <div>
            @if($producto->imagen)
                <img src="{{ str_starts_with($producto->imagen, 'http')
                     ? $producto->imagen
                     : asset('storage/' . $producto->imagen) }}"
                     alt="{{ $producto->nombre }}"
                     style="
                        width:100%;
                        height:380px;
                        object-fit:cover;
                        border-radius:12px;
                     ">
            @else
                <div style="
                    height:320px;
                    background:#f3f4f6;
                    border-radius:12px;
                    display:flex;
                    align-items:center;
                    justify-content:center;
                    color:#9ca3af;
                    font-weight:700;
                ">
                    Sin imagen
                </div>
            @endif
        </div>

        <div>
            <span class="badge">
                {{ $producto->categoria->nombre ?? 'Categoría' }}
            </span>

            <h1 style="font-size:2.4rem;margin:20px 0 10px;font-weight:900;">
                {{ $producto->nombre }}
            </h1>

            <p style="color:#6b7280;margin-bottom:20px;">
                {{ $producto->descripcion }}
            </p>

            <div class="price" style="font-size:3rem;margin-bottom:20px;">
                S/. {{ number_format($producto->precio, 2) }}
            </div>

            <p><strong>Stock:</strong> {{ $producto->stock }}</p>
            <p><strong>Estado:</strong> {{ ucfirst($producto->estado) }}</p>
            <p><strong>Proveedor:</strong> {{ $producto->proveedor->nombre ?? 'No asignado' }}</p>

            <div style="margin-top:25px;display:flex;gap:12px;flex-wrap:wrap;">
                @if(Auth::user()->role_id == 3)
                    <form action="{{ route('carrito.agregar', $producto->id) }}" method="POST">
    @csrf

    <label>Cantidad</label>

    <input type="number"
           name="cantidad"
           value="1"
           min="1"
           max="{{ $producto->stock }}">

    <div style="display:flex;gap:12px;margin-top:18px;align-items:center;">

        <button type="submit"
                name="accion"
                value="ir_carrito"
                class="btn-primary">
            Agregar al carrito
        </button>

        <a href="{{ route('productos.index') }}"
           class="btn-dark">
            Volver al catálogo
        </a>

    </div>
</form>
                @endif

            </div>
        </div>

    </div>

</div>

<h2 class="section-title" style="margin-top:40px;">
    También puedes ver
</h2>

<div class="demo-grid">

    @forelse($productosRelacionados as $relacionado)

        <div class="demo-card"
             onclick="window.location='{{ route('productos.show', $relacionado->id) }}'"
             style="cursor:pointer;">

            @if($relacionado->imagen)
                <img src="{{ str_starts_with($relacionado->imagen, 'http')
                     ? $relacionado->imagen
                     : asset('storage/' . $relacionado->imagen) }}"
                     alt="{{ $relacionado->nombre }}"
                     style="
                        width:100%;
                        height:160px;
                        object-fit:cover;
                        border-radius:8px;
                        margin-bottom:12px;
                     ">
            @else
                <div style="
                    height:160px;
                    background:#f3f4f6;
                    border-radius:8px;
                    display:flex;
                    align-items:center;
                    justify-content:center;
                    color:#9ca3af;
                    margin-bottom:12px;
                ">
                    Sin imagen
                </div>
            @endif

            <span class="badge">
                {{ $relacionado->categoria->nombre ?? 'Categoría' }}
            </span>

            <h3>
                {{ $relacionado->nombre }}
            </h3>

            <div class="price">
                S/. {{ number_format($relacionado->precio, 2) }}
            </div>

            <p>
                Stock: {{ $relacionado->stock }}
            </p>

        </div>

    @empty

        <div class="card">
            No hay otros productos disponibles.
        </div>

    @endforelse

</div>

@endsection