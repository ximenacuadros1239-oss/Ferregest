@extends('layouts.ferregest')

@section('contenido')

<h2 class="section-title">
    🏆 Productos más vendidos
</h2>

<div class="demo-grid">

@foreach($productosOrdenados as $index => $producto)

<div class="demo-card">

    <span class="badge">
        Ranking #{{ $index + 1 }}
    </span>

    <h3>
        {{ $producto->nombre }}
    </h3>

    <div class="price">
        {{ $producto->vendidos }}
    </div>

    <p>
        Unidades vendidas
    </p>

</div>

@endforeach

</div>

@endsection