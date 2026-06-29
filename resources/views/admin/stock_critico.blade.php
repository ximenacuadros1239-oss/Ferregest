@extends('layouts.ferregest')

@section('contenido')

<h2 class="section-title">Stock Crítico</h2>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Producto</th>
                <th>Stock</th>
                <th>Precio</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse($productos as $producto)
                <tr>
                    <td>{{ $producto->id }}</td>
                    <td>{{ $producto->nombre }}</td>
                    <td style="color:#dc2626;font-weight:900;">
                        {{ $producto->stock }}
                    </td>
                    <td>S/. {{ number_format($producto->precio, 2) }}</td>
                    <td>{{ ucfirst($producto->estado) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;">
                        No hay productos con stock crítico.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection