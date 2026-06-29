@extends('layouts.ferregest')

@section('contenido')

<h2 class="section-title">Punto de Venta</h2>

@if(session('error'))
    <div style="background:#fee2e2;color:#991b1b;padding:15px;border-radius:10px;margin-bottom:20px;">
        {{ session('error') }}
    </div>
@endif

<form action="{{ route('vendedor.ventas.store') }}" method="POST" id="formVenta">
    @csrf

    <div id="inputsProductos"></div>

    <div class="pos-layout">

        <div class="card">
            <h3 style="margin-bottom:15px;">Productos disponibles</h3>

            <div class="pos-filtros">
                <input type="text"
                       id="buscarProducto"
                       placeholder="Buscar producto..."
                       onkeyup="filtrarProductos()">

                <select id="filtrarCategoria" onchange="filtrarProductos()">
                    <option value="">Todas las categorías</option>

                    @foreach($categorias as $categoria)
                        <option value="{{ $categoria->id }}">
                            {{ $categoria->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="pos-grid">
                @foreach($productos as $producto)

                    @php
                        $img = $producto->imagen
                            ? (str_starts_with($producto->imagen, 'http')
                                ? $producto->imagen
                                : asset('storage/' . $producto->imagen))
                            : asset('img/sin-imagen.png');
                    @endphp

                    <div class="pos-product"
                         data-id="{{ $producto->id }}"
                         data-nombre="{{ strtolower($producto->nombre) }}"
                         data-categoria="{{ $producto->categoria_id }}">

                        <img src="{{ $img }}"
                             onerror="this.onerror=null;this.src='{{ asset('img/sin-imagen.png') }}';">

                        <h4>{{ $producto->nombre }}</h4>

                        <p>{{ $producto->categoria->nombre ?? 'Sin categoría' }}</p>
                        <p>Stock: {{ $producto->stock }}</p>

                        <strong>S/. {{ number_format($producto->precio, 2) }}</strong>

                        <button type="button"
                                class="btn-primary"
                                style="width:100%;margin-top:12px;"
                                onclick="agregarProducto(
                                    {{ $producto->id }},
                                    '{{ addslashes($producto->nombre) }}',
                                    {{ $producto->precio }},
                                    {{ $producto->stock }}
                                )">
                            Agregar
                        </button>

                    </div>

                @endforeach
            </div>
        </div>

        <div class="card pos-carrito">
            <h3 style="margin-bottom:15px;">Venta actual</h3>

            <div id="carritoVacio" style="color:#6b7280;margin-bottom:15px;">
                Aún no agregaste productos.
            </div>

            <div id="listaCarrito"></div>

            <div class="resumen-pos">
                <div>
                    <span>Subtotal</span>
                    <strong>S/. <span id="subtotalVenta">0.00</span></strong>
                </div>

                <div>
                    <span>IGV (18%)</span>
                    <strong>S/. <span id="igvVenta">0.00</span></strong>
                </div>

                <hr>

                <div class="total">
                    <span>Total</span>
                    <strong>S/. <span id="totalVenta">0.00</span></strong>
                </div>
            </div>

            <label style="margin-top:18px;">Método de pago</label>
            <select name="metodo_pago" required>
                <option value="">Seleccione método</option>
                <option value="Efectivo">💵 Efectivo</option>
                <option value="Yape">📱 Yape</option>
                <option value="Transferencia">🏦 Transferencia</option>
                <option value="Tarjeta POS">💳 Tarjeta POS</option>
            </select>

            <button type="submit"
                    class="btn-primary"
                    style="width:100%;margin-top:18px;"
                    onclick="return validarVenta()">
                Registrar Venta
            </button>

            <a href="{{ route('dashboard') }}"
               class="btn-dark"
               style="display:block;text-align:center;margin-top:10px;text-decoration:none;">
                Cancelar
            </a>
        </div>

    </div>
</form>

<style>
.pos-layout{
    display:grid;
    grid-template-columns:1fr 380px;
    gap:25px;
    align-items:start;
}

.pos-filtros{
    display:grid;
    grid-template-columns:1fr 220px;
    gap:12px;
    margin-bottom:18px;
}

.pos-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(190px,1fr));
    gap:18px;
}

.pos-product{
    background:white;
    border:1px solid #e5e7eb;
    border-radius:14px;
    padding:16px;
    transition:.2s ease;
}

.pos-product:hover{
    transform:translateY(-4px);
    box-shadow:0 8px 18px rgba(0,0,0,.12);
    border-color:#ff8500;
}

.pos-product img{
    width:100%;
    height:120px;
    object-fit:cover;
    border-radius:10px;
    background:#f3f4f6;
    margin-bottom:12px;
}

.pos-product h4{
    margin-bottom:8px;
    color:#111827;
}

.pos-product p{
    color:#6b7280;
    font-size:.9rem;
    margin-bottom:4px;
}

.pos-product strong{
    color:#ff8500;
    font-size:1.2rem;
}

.pos-carrito{
    position:sticky;
    top:120px;
}

.item-carrito{
    border-bottom:1px solid #e5e7eb;
    padding:12px 0;
}

.item-top{
    display:flex;
    justify-content:space-between;
    gap:10px;
}

.item-top strong{
    color:#111827;
}

.item-subtotal{
    color:#ff8500;
    font-weight:900;
}

.item-actions{
    display:flex;
    align-items:center;
    gap:8px;
    margin-top:10px;
}

.qty-btn{
    width:32px;
    height:32px;
    border:none;
    border-radius:8px;
    background:#f3f4f6;
    cursor:pointer;
    font-weight:900;
}

.delete-btn{
    margin-left:auto;
    border:none;
    background:#fee2e2;
    color:#991b1b;
    border-radius:8px;
    padding:7px 10px;
    cursor:pointer;
}

.resumen-pos{
    margin-top:20px;
    background:#f9fafb;
    padding:15px;
    border-radius:10px;
}

.resumen-pos div{
    display:flex;
    justify-content:space-between;
    margin-bottom:10px;
}

.resumen-pos .total{
    font-size:1.2rem;
    font-weight:900;
    color:#ff8500;
}

@media(max-width:900px){
    .pos-layout{
        grid-template-columns:1fr;
    }

    .pos-carrito{
        position:static;
    }

    .pos-filtros{
        grid-template-columns:1fr;
    }
}
</style>

<script>
let carrito = [];

function agregarProducto(id, nombre, precio, stock){
    let existente = carrito.find(item => item.id === id);

    if(existente){
        if(existente.cantidad < existente.stock){
            existente.cantidad++;
        }else{
            alert('No hay más stock disponible.');
        }
    }else{
        carrito.push({
            id: id,
            nombre: nombre,
            precio: parseFloat(precio),
            stock: parseInt(stock),
            cantidad: 1
        });
    }

    renderCarrito();
}

function sumarCantidad(id){
    let item = carrito.find(p => p.id === id);

    if(item.cantidad < item.stock){
        item.cantidad++;
    }else{
        alert('No hay más stock disponible.');
    }

    renderCarrito();
}

function restarCantidad(id){
    let item = carrito.find(p => p.id === id);

    if(item.cantidad > 1){
        item.cantidad--;
    }else{
        carrito = carrito.filter(p => p.id !== id);
    }

    renderCarrito();
}

function eliminarProducto(id){
    carrito = carrito.filter(p => p.id !== id);
    renderCarrito();
}

function renderCarrito(){
    const lista = document.getElementById('listaCarrito');
    const vacio = document.getElementById('carritoVacio');
    const inputs = document.getElementById('inputsProductos');

    lista.innerHTML = '';
    inputs.innerHTML = '';

    let subtotal = 0;

    carrito.forEach((item, index) => {
        let itemSubtotal = item.precio * item.cantidad;
        subtotal += itemSubtotal;

        lista.innerHTML += `
            <div class="item-carrito">
                <div class="item-top">
                    <strong>${item.nombre}</strong>
                    <span class="item-subtotal">S/. ${itemSubtotal.toFixed(2)}</span>
                </div>

                <div class="item-actions">
                    <button type="button" class="qty-btn" onclick="restarCantidad(${item.id})">-</button>
                    <span>${item.cantidad}</span>
                    <button type="button" class="qty-btn" onclick="sumarCantidad(${item.id})">+</button>

                    <button type="button" class="delete-btn" onclick="eliminarProducto(${item.id})">🗑️</button>
                </div>
            </div>
        `;

        inputs.innerHTML += `
            <input type="hidden" name="productos[${index}][id]" value="${item.id}">
            <input type="hidden" name="productos[${index}][cantidad]" value="${item.cantidad}">
        `;
    });

    vacio.style.display = carrito.length === 0 ? 'block' : 'none';

    let igv = subtotal * 0.18;
    let total = subtotal + igv;

    document.getElementById('subtotalVenta').innerText = subtotal.toFixed(2);
    document.getElementById('igvVenta').innerText = igv.toFixed(2);
    document.getElementById('totalVenta').innerText = total.toFixed(2);
}

function validarVenta(){
    if(carrito.length === 0){
        alert('Agrega al menos un producto a la venta.');
        return false;
    }

    return true;
}

function filtrarProductos(){
    let texto = document.getElementById('buscarProducto').value.toLowerCase();
    let categoria = document.getElementById('filtrarCategoria').value;

    let productos = document.querySelectorAll('.pos-product');

    productos.forEach(function(producto){
        let nombre = producto.getAttribute('data-nombre');
        let categoriaProducto = producto.getAttribute('data-categoria');

        let coincideNombre = nombre.includes(texto);
        let coincideCategoria = categoria === '' || categoria === categoriaProducto;

        producto.style.display = coincideNombre && coincideCategoria ? 'block' : 'none';
    });
}
</script>

@endsection