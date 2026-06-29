@extends('layouts.ferregest')

@section('contenido')

<h2 class="section-title">
    Carrito
</h2>

@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

@if($carrito && $carrito->detalles->count() > 0)

@php
    $subtotalGeneral = 0;
    $envioGratisDesde = 90;
@endphp

<div style="display:grid;grid-template-columns:1fr 320px;gap:25px;align-items:start;">

    <div>

        @foreach($carrito->detalles as $detalle)

            @php
                $subtotal = $detalle->cantidad * $detalle->precio_unitario;
                $subtotalGeneral += $subtotal;
            @endphp

            <div class="cart-product-card">

                <div>
                    @if($detalle->producto->imagen)
                        <img src="{{ asset('storage/' . $detalle->producto->imagen) }}" class="cart-img">
                    @else
                        <div class="cart-img cart-no-img">
                            Sin imagen
                        </div>
                    @endif
                </div>

                <div class="cart-info">
                    <h3>{{ $detalle->producto->nombre }}</h3>

                    <p>
                        {{ $detalle->producto->descripcion ?? 'Producto de ferretería disponible para compra.' }}
                    </p>

                    <div class="cart-actions">

                        <form action="{{ route('carrito.restar', $detalle->id) }}" method="POST">
                            @csrf
                            <button class="qty-btn" type="submit">-</button>
                        </form>

                        <span class="qty-number">{{ $detalle->cantidad }}</span>

                        <form action="{{ route('carrito.sumar', $detalle->id) }}" method="POST">
                            @csrf
                            <button class="qty-btn" type="submit">+</button>
                        </form>

                        <form action="{{ route('carrito.eliminar', $detalle->id) }}"
                              method="POST"
                              onsubmit="return confirm('¿Eliminar producto del carrito?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="delete-btn">
                                🗑️
                            </button>
                        </form>

                    </div>
                </div>

                <div class="cart-price">
                    S/. {{ number_format($subtotal, 2) }}
                </div>

            </div>

        @endforeach

    </div>

    @php
        $igv = $subtotalGeneral * 0.18;
        $envio = $subtotalGeneral >= $envioGratisDesde ? 0 : 20;
        $totalFinal = $subtotalGeneral + $igv + $envio;
    @endphp

    <div class="cart-summary">

        <h3>Resumen del Carrito</h3>

        <div class="summary-row">
            <span>Subtotal</span>
            <strong>S/. {{ number_format($subtotalGeneral, 2) }}</strong>
        </div>

        <div class="summary-row">
            <span>IGV (18%)</span>
            <strong>S/. {{ number_format($igv, 2) }}</strong>
        </div>

        <div class="summary-row">
            <span>Envío</span>
            <strong>
                @if($envio == 0)
                    Gratis
                @else
                    S/. {{ number_format($envio, 2) }}
                @endif
            </strong>
        </div>

        @if($subtotalGeneral < $envioGratisDesde)
            <p style="color:#6b7280;font-size:13px;margin:12px 0;">
                Te faltan S/. {{ number_format($envioGratisDesde - $subtotalGeneral, 2) }}
                para obtener envío gratis.
            </p>
        @else
            <p style="color:#15803d;font-size:13px;margin:12px 0;font-weight:700;">
                ✓ ¡Felicidades! Obtuviste envío gratis.
            </p>
        @endif

        <hr>

        <div class="summary-row total">
            <span>Total</span>
            <strong>S/. {{ number_format($totalFinal, 2) }}</strong>
        </div>

        <form action="{{ route('carrito.confirmar') }}" method="POST">
            @csrf

            <button type="submit" class="btn-primary" style="width:100%;margin-top:18px;">
                Continuar al Pago
            </button>
        </form>

    </div>

</div>

<style>
.cart-product-card{
    background:white;
    border-radius:12px;
    padding:18px;
    display:grid;
    grid-template-columns:110px 1fr 140px;
    gap:20px;
    align-items:center;
    margin-bottom:18px;
    box-shadow:0 2px 8px rgba(0,0,0,.08);
}

.cart-img{
    width:100px;
    height:100px;
    object-fit:cover;
    border-radius:8px;
}

.cart-no-img{
    background:#f3f4f6;
    display:flex;
    align-items:center;
    justify-content:center;
    color:#9ca3af;
    font-size:12px;
}

.cart-info h3{
    font-size:1.1rem;
    margin-bottom:6px;
}

.cart-info p{
    color:#6b7280;
    font-size:.9rem;
    margin-bottom:12px;
}

.cart-actions{
    display:flex;
    align-items:center;
    gap:10px;
}

.qty-btn{
    width:35px;
    height:35px;
    border:none;
    border-radius:6px;
    background:#f3f4f6;
    font-size:18px;
    cursor:pointer;
}

.qty-number{
    min-width:25px;
    text-align:center;
    font-weight:700;
}

.delete-btn{
    width:35px;
    height:35px;
    border:none;
    border-radius:6px;
    background:#fee2e2;
    cursor:pointer;
}

.cart-price{
    color:#ff8500;
    font-size:1.4rem;
    font-weight:900;
    text-align:right;
}

.cart-summary{
    background:white;
    border-radius:12px;
    padding:22px;
    box-shadow:0 2px 8px rgba(0,0,0,.08);
    position:sticky;
    top:170px;
}

.cart-summary h3{
    margin-bottom:18px;
}

.summary-row{
    display:flex;
    justify-content:space-between;
    margin-bottom:12px;
    color:#374151;
}

.summary-row.total{
    font-size:1.2rem;
    font-weight:900;
    margin-top:15px;
}

@media(max-width:900px){
    div[style*="grid-template-columns:1fr 320px"]{
        grid-template-columns:1fr !important;
    }

    .cart-product-card{
        grid-template-columns:90px 1fr;
    }

    .cart-price{
        grid-column:1 / -1;
        text-align:left;
    }
}
</style>

@else

<div class="card">

    <h3 style="margin-bottom:10px;">
        Tu carrito está vacío
    </h3>

    <p style="color:#6b7280;margin-bottom:18px;">
        Agrega productos desde el catálogo para comenzar una compra.
    </p>

    <a href="{{ route('productos.index') }}" class="btn-primary">
        Ir al catálogo
    </a>

</div>

@endif

@endsection