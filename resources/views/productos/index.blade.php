@extends('layouts.ferregest')

@section('contenido')

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:25px;gap:20px;">

    <h2 class="section-title" style="margin-bottom:0;">
        Catálogo de Productos
    </h2>

    @if(Auth::user()->role_id == 1)
        <a href="{{ route('productos.create') }}" class="btn-primary">
            + Nuevo Producto
        </a>
    @endif

</div>

@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card" style="margin-bottom:25px;">
    <form method="GET" action="{{ route('productos.index') }}"
          style="display:flex;gap:15px;align-items:end;flex-wrap:wrap;">

        <div style="min-width:320px;">
            <label>Buscar producto</label>
            <input type="text"
                   name="buscar"
                   value="{{ request('buscar') }}"
                   placeholder="Buscar producto...">
        </div>

        <div style="min-width:260px;">
            <label>Filtrar por categoría</label>
            <select name="categoria_id">
                <option value="">Todas las categorías</option>
                @foreach($categorias as $categoria)
                    <option value="{{ $categoria->id }}"
                        {{ request('categoria_id') == $categoria->id ? 'selected' : '' }}>
                        {{ $categoria->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn-primary">Filtrar</button>
        <a href="{{ route('productos.index') }}" class="btn-dark">Limpiar</a>
    </form>
</div>

<div class="demo-grid">

    @forelse($productos as $producto)

        <div class="demo-card"
             onclick="window.location='{{ route('productos.show', $producto->id) }}'"
             style="cursor:pointer;">

            @if($producto->imagen)
                <img src="{{ str_starts_with($producto->imagen, 'http')
                ? $producto->imagen 
                : asset('storage/' . $producto->imagen) }}"
                     alt="{{ $producto->nombre }}"
                     style="width:100%;height:180px;object-fit:cover;border-radius:8px;margin-bottom:12px;">
            @else
                <div style="height:180px;background:#f3f4f6;border-radius:8px;display:flex;justify-content:center;align-items:center;color:#9ca3af;margin-bottom:12px;">
                    Sin imagen
                </div>
            @endif

            <span class="badge">
                {{ $producto->categoria->nombre ?? 'Categoría' }}
            </span>

            <h3>{{ $producto->nombre }}</h3>

            <div class="price">
                S/. {{ number_format($producto->precio, 2) }}
            </div>

            <p>Stock disponible: {{ $producto->stock }}</p>

            <div style="margin-top:15px;display:flex;flex-direction:column;gap:10px;">

                @if(Auth::user()->role_id == 3)

                    <button type="button"
                            class="btn-dark"
                            style="width:100%;"
                            onclick="event.stopPropagation(); abrirModalCarrito(
                                {{ $producto->id }},
                                '{{ addslashes($producto->nombre) }}',
                                '{{ $producto->precio }}',
                                '{{ $producto->imagen ? asset('storage/' . $producto->imagen) : '' }}',
                                {{ $producto->stock }}
                            )">
                        Agregar al carrito
                    </button>

                @endif

                @if(Auth::user()->role_id == 1)

                    <a href="{{ route('productos.edit', $producto->id) }}"
                       class="btn-primary"
                       style="text-align:center;"
                       onclick="event.stopPropagation();">
                        Editar
                    </a>

                    <form action="{{ route('productos.destroy', $producto->id) }}"
                          method="POST"
                          onclick="event.stopPropagation();">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="btn-danger"
                                style="width:100%;"
                                onclick="return confirm('¿Eliminar producto?')">
                            Eliminar
                        </button>
                    </form>

                @endif

                @if(Auth::user()->role_id == 2)
                    <div style="text-align:center;padding:10px;background:#f3f4f6;border-radius:8px;font-weight:700;">
                        Solo consulta
                    </div>
                @endif

            </div>
        </div>

    @empty

        <div class="card" style="grid-column:1 / -1;text-align:center;padding:40px;">
            <h3>No existen productos registrados</h3>
            <p style="color:#6b7280;">
                Intenta cambiar el filtro o agrega nuevos productos.
            </p>
        </div>

    @endforelse

</div>

@if(Auth::user()->role_id == 3)

{{-- MODAL PARA ELEGIR CANTIDAD --}}
<div id="modalCarrito" class="modal-carrito">
    <div class="modal-contenido">

        <div class="modal-header">
            <h2>✅ Producto agregado a tu Carro</h2>
            <button type="button" onclick="cerrarModalCarrito()">×</button>
        </div>

        <form id="formCarrito" method="POST">
            @csrf

            <div class="modal-body">

                <img id="modalImagen" src="" alt="Producto">

                <div>
                    <p id="modalNombre" class="modal-nombre"></p>
                    <p id="modalPrecio" class="modal-precio"></p>
                </div>

                <div class="cantidad-control">
                    <button type="button" onclick="restarCantidad()">-</button>

                    <input type="number"
                           id="modalCantidad"
                           name="cantidad"
                           value="1"
                           min="1">

                    <button type="button" onclick="sumarCantidad()">+</button>
                </div>

                <p id="modalStock" class="modal-stock"></p>

            </div>

            <div class="modal-footer">
                <button type="submit"
                        name="accion"
                        value="seguir"
                        class="seguir">
                    Seguir comprando
                </button>

                <button type="submit"
                        name="accion"
                        value="ir_carrito"
                        class="ir-carro">
                    Ir al carrito
                </button>
            </div>

        </form>
    </div>
</div>

{{-- CARRITO FLOTANTE --}}
<div class="cart-floating">

    <button class="cart-button" onclick="toggleCart()">
        🛒
    </button>

    <div id="cartBox" class="cart-box">

        <h3 style="margin-bottom:15px;">
            Lista de compras
        </h3>

        @if($carrito && $carrito->detalles->count() > 0)

            @php $total = 0; @endphp

            @foreach($carrito->detalles as $detalle)

                @php
                    $subtotal = $detalle->cantidad * $detalle->precio_unitario;
                    $total += $subtotal;
                @endphp

                <div class="cart-item">
                    <strong>{{ $detalle->producto->nombre }}</strong>

                    <p>Cantidad: {{ $detalle->cantidad }}</p>

                    <span>S/. {{ number_format($subtotal, 2) }}</span>
                </div>

            @endforeach

            <div class="cart-total">
                Total: S/. {{ number_format($total, 2) }}
            </div>

            <a href="{{ route('carrito.index') }}"
               class="btn-primary"
               style="display:block;text-align:center;margin-top:15px;">
                Ver carrito
            </a>

        @else

            <p style="color:#6b7280;">
                Aún no agregaste productos.
            </p>

        @endif

    </div>
</div>

<style>
.modal-carrito{
    display:none;
    position:fixed;
    inset:0;
    background:rgba(0,0,0,.35);
    z-index:9999;
    justify-content:center;
    align-items:center;
}

.modal-carrito.show{
    display:flex;
}

.modal-contenido{
    background:white;
    width:720px;
    max-width:95%;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,.25);
}

.modal-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:18px 24px;
    border-bottom:1px solid #e5e7eb;
}

.modal-header h2{
    font-size:1.4rem;
    font-weight:500;
}

.modal-header button{
    border:none;
    background:white;
    font-size:28px;
    cursor:pointer;
}

.modal-body{
    display:grid;
    grid-template-columns:80px 1fr 160px 160px;
    gap:20px;
    align-items:center;
    padding:25px;
}

.modal-body img{
    width:70px;
    height:70px;
    object-fit:cover;
    border:1px solid #e5e7eb;
}

.modal-nombre{
    font-weight:700;
}

.modal-precio{
    color:#ff8500;
    font-size:1.4rem;
    font-weight:800;
}

.cantidad-control{
    display:flex;
    align-items:center;
    gap:10px;
}

.cantidad-control button{
    width:38px;
    height:38px;
    border:none;
    background:#f3f4f6;
    font-size:20px;
    cursor:pointer;
}

.cantidad-control input{
    width:55px;
    text-align:center;
    margin:0;
}

.modal-stock{
    color:#6b7280;
}

.modal-footer{
    display:flex;
    justify-content:flex-end;
    gap:25px;
    padding:20px 24px;
    background:#f9fafb;
}

.seguir{
    border:none;
    background:transparent;
    text-decoration:underline;
    cursor:pointer;
    font-size:1rem;
}

.ir-carro{
    border:none;
    background:#ff8500;
    color:white;
    padding:12px 28px;
    border-radius:25px;
    font-size:1.1rem;
    font-weight:700;
    cursor:pointer;
}

.cart-floating{
    position:fixed;
    right:25px;
    bottom:25px;
    z-index:9998;
}

.cart-button{
    width:65px;
    height:65px;
    border:none;
    border-radius:50%;
    background:#ff8500;
    color:white;
    font-size:28px;
    cursor:pointer;
    box-shadow:0 6px 20px rgba(0,0,0,.25);
}

.cart-box{
    display:none;
    position:absolute;
    right:0;
    bottom:80px;
    width:320px;
    background:white;
    border-radius:12px;
    padding:20px;
    box-shadow:0 8px 25px rgba(0,0,0,.20);
}

.cart-box.show{
    display:block;
}

.cart-item{
    border-bottom:1px solid #e5e7eb;
    padding:10px 0;
}

.cart-item p{
    font-size:13px;
    color:#6b7280;
    margin:5px 0;
}

.cart-item span{
    color:#ff8500;
    font-weight:700;
}

.cart-total{
    margin-top:15px;
    font-size:18px;
    font-weight:900;
}
</style>

<script>
let stockMaximo = 1;

function abrirModalCarrito(id, nombre, precio, imagen, stock){
    stockMaximo = stock;

    document.getElementById('modalNombre').innerText = nombre;
    document.getElementById('modalPrecio').innerText = 'S/. ' + parseFloat(precio).toFixed(2);
    document.getElementById('modalCantidad').value = 1;
    document.getElementById('modalCantidad').max = stock;
    document.getElementById('modalStock').innerText = 'Máximo ' + stock + ' unidades.';

    document.getElementById('modalImagen').src = imagen || '';

    document.getElementById('formCarrito').action = '/carrito/agregar/' + id;
    document.getElementById('modalCarrito').classList.add('show');
}

function cerrarModalCarrito(){
    document.getElementById('modalCarrito').classList.remove('show');
}

function sumarCantidad(){
    let input = document.getElementById('modalCantidad');
    let cantidad = parseInt(input.value);

    if(cantidad < stockMaximo){
        input.value = cantidad + 1;
    }
}

function restarCantidad(){
    let input = document.getElementById('modalCantidad');
    let cantidad = parseInt(input.value);

    if(cantidad > 1){
        input.value = cantidad - 1;
    }
}

function toggleCart() {
    document.getElementById('cartBox').classList.toggle('show');
}
</script>

@endif

@endsection