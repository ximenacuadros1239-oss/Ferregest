@extends('layouts.ferregest')

@section('contenido')

@if(Auth::user()->role_id == 1)

    <h1 class="section-title">Panel de Administración</h1>

    <div class="demo-grid">

        <div class="demo-card">
            <span class="badge">Inventario</span>
            <h3>Productos</h3>
            <div class="price">{{ $totalProductos }}</div>
            <p>Productos registrados.</p>
        </div>

        <div class="demo-card">
            <span class="badge">Clasificación</span>
            <h3>Categorías</h3>
            <div class="price">{{ $totalCategorias }}</div>
            <p>Categorías disponibles.</p>
        </div>

        <div class="demo-card">
            <span class="badge">Abastecimiento</span>
            <h3>Proveedores</h3>
            <div class="price">{{ $totalProveedores }}</div>
            <p>Proveedores registrados.</p>
        </div>

        <div class="demo-card">
            <span class="badge">Pedidos</span>
            <h3>Pedidos pagados</h3>
            <div class="price">{{ $pedidosPagados }}</div>
            <p>Pedidos confirmados por pago.</p>
        </div>

        <div class="demo-card">
            <span class="badge">Pendientes</span>
            <h3>Pendientes de pago</h3>
            <div class="price">{{ $pedidosPendientesPago }}</div>
            <p>Pedidos creados, pero aún no pagados.</p>
        </div>

        <div class="demo-card">
            <span class="badge">Ventas</span>
            <h3>Total Vendido</h3>
            <div class="price">S/. {{ number_format($totalVentas, 2) }}</div>
            <p>Ventas aprobadas.</p>
        </div>

        <a href="{{ route('admin.arbol.avl') }}"
   class="demo-card"
   style="text-decoration:none;">

    <span class="badge">Estructura de datos</span>
    <h3>Árbol AVL de Stock</h3>
    <p>Visualizar productos ordenados y balanceados por stock.</p>
</a>

<a href="{{ route('admin.heapsort') }}"
   class="demo-card"
   style="text-decoration:none;">

    <span class="badge">
        Heapsort
    </span>

    <h3>
        Productos más vendidos
    </h3>

    <p>
        Ranking de productos utilizando Heapsort.
    </p>

</a>

<a href="{{ route('admin.stock.critico') }}" class="demo-card" style="text-decoration:none;">
    <span class="badge">Inventario</span>
    <h3>Stock Crítico</h3>
    <p>Productos con stock menor o igual a 5 usando procedimiento almacenado.</p>
</a>

        <a href="{{ route('admin.pedidos') }}"
   class="demo-card"
   style="text-decoration:none;">

    <span class="badge">
        Logística
    </span>

    <h3>
        Gestión de Pedidos
    </h3>

    <p>
        Administrar estados de pedidos.
    </p>

</a>

    </div>

@endif

@if(Auth::user()->role_id == 2)

    <h1 class="section-title">Panel de Vendedor</h1>

    <div class="demo-grid">

        <a href="{{ route('productos.index') }}" class="demo-card" style="text-decoration:none;">
            <span class="badge">Consulta</span>
            <h3>Productos</h3>
            <p>Consultar productos disponibles.</p>
        </a>

        <a href="{{ route('vendedor.ventas.create') }}" class="demo-card" style="text-decoration:none;">
            <span class="badge">Venta presencial</span>
            <h3>Registrar Venta</h3>
            <p>Registrar una venta realizada por el vendedor.</p>
        </a>

    </div>

@endif

@if(Auth::user()->role_id == 3)

    <h1 class="section-title">Bienvenido a FerreGest</h1>

    <div class="demo-grid">

        <a href="{{ route('productos.index') }}" class="demo-card" style="text-decoration:none;">
            <span class="badge">Catálogo</span>
            <h3>Productos</h3>
            <p>Explora nuestro catálogo.</p>
        </a>

        <a href="{{ route('carrito.index') }}" class="demo-card" style="text-decoration:none;">
            <span class="badge">Compra</span>
            <h3>Mi Carrito</h3>
            <p>Ver productos agregados.</p>
        </a>

        <a href="{{ route('pedidos.index') }}" class="demo-card" style="text-decoration:none;">
            <span class="badge">Historial</span>
            <h3>Mis Pedidos</h3>
            <p>Consultar historial de compras.</p>
        </a>

    </div>

@endif

@endsection