@extends('layouts.ferregest')

@section('contenido')

<h2 class="section-title">
    Nuevo Producto
</h2>

<div class="card">

    <form action="{{ route('productos.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <label>Categoría</label>
        <select name="categoria_id" required>
            <option value="">Seleccione</option>

            @foreach($categorias as $categoria)
                <option value="{{ $categoria->id }}"
                    {{ old('categoria_id') == $categoria->id ? 'selected' : '' }}>
                    {{ $categoria->nombre }}
                </option>
            @endforeach
        </select>

        <label>Proveedor</label>
        <select name="proveedor_id">
            <option value="">Sin proveedor</option>

            @foreach($proveedores as $proveedor)
                <option value="{{ $proveedor->id }}"
                    {{ old('proveedor_id') == $proveedor->id ? 'selected' : '' }}>
                    {{ $proveedor->nombre }}
                </option>
            @endforeach
        </select>

        <label>Nombre del Producto</label>
        <input
            type="text"
            name="nombre"
            value="{{ old('nombre') }}"
            placeholder="Ej. Taladro Industrial"
            required>

        <label>Descripción</label>
        <textarea
            name="descripcion"
            rows="4"
            placeholder="Descripción del producto">{{ old('descripcion') }}</textarea>

        <label>Precio</label>
        <input
            type="number"
            step="0.01"
            name="precio"
            value="{{ old('precio') }}"
            placeholder="0.00"
            required>

        <label>Stock</label>
        <input
            type="number"
            name="stock"
            value="{{ old('stock') }}"
            placeholder="Cantidad disponible"
            required>

        <label>Estado</label>
        <select name="estado">
            <option value="activo"
                {{ old('estado') == 'activo' ? 'selected' : '' }}>
                Activo
            </option>

            <option value="inactivo"
                {{ old('estado') == 'inactivo' ? 'selected' : '' }}>
                Inactivo
            </option>
        </select>

        <label>Imagen del Producto</label>
        <input
            type="file"
            name="imagen">

        <div style="display:flex;gap:12px;margin-top:20px;">
            <button type="submit" class="btn-primary">
                Guardar
            </button>

            <a href="{{ route('productos.index') }}" class="btn-dark">
                Cancelar
            </a>
        </div>

    </form>

</div>

@if(session('error'))
<script>
Swal.fire({
    icon: 'error',
    title: 'No se pudo registrar el producto',
    text: '{{ session("error") }}',
    confirmButtonColor: '#ff8500',
    confirmButtonText: 'Entendido'
});
</script>
@endif

@endsection