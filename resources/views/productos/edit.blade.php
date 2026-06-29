@extends('layouts.ferregest')

@section('contenido')

<h2 class="section-title">
    Editar Producto
</h2>

<div class="card">

    <form action="{{ route('productos.update', $producto->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <label>Categoría</label>

        <select name="categoria_id" required>

            @foreach($categorias as $categoria)

                <option value="{{ $categoria->id }}"
                    {{ $producto->categoria_id == $categoria->id ? 'selected' : '' }}>

                    {{ $categoria->nombre }}

                </option>

            @endforeach

        </select>

        <label>Proveedor</label>

        <select name="proveedor_id">

            <option value="">
                Sin proveedor
            </option>

            @foreach($proveedores as $proveedor)

                <option value="{{ $proveedor->id }}"
                    {{ $producto->proveedor_id == $proveedor->id ? 'selected' : '' }}>

                    {{ $proveedor->nombre }}

                </option>

            @endforeach

        </select>

        <label>Nombre del Producto</label>

        <input type="text"
               name="nombre"
               value="{{ old('nombre', $producto->nombre) }}"
               required>

        <label>Descripción</label>

        <textarea name="descripcion"
                  rows="4">{{ old('descripcion', $producto->descripcion) }}</textarea>

        <label>Precio</label>

        <input type="number"
               step="0.01"
               name="precio"
               value="{{ old('precio', $producto->precio) }}"
               required>

        <label>Stock</label>

        <input type="number"
               name="stock"
               value="{{ old('stock', $producto->stock) }}"
               required>

        <label>Estado</label>

        <select name="estado">

            <option value="activo"
                {{ $producto->estado == 'activo' ? 'selected' : '' }}>
                Activo
            </option>

            <option value="inactivo"
                {{ $producto->estado == 'inactivo' ? 'selected' : '' }}>
                Inactivo
            </option>

        </select>

        @if($producto->imagen)

            <label>Imagen Actual</label>

            <div style="margin-bottom:20px;">

                <img src="{{ asset('storage/' . $producto->imagen) }}"
                     alt="Producto"
                     style="
                        width:180px;
                        border-radius:10px;
                        border:1px solid #ddd;
                     ">

            </div>

        @endif

        <label>Nueva Imagen</label>

        <input type="file"
               name="imagen">

        <div style="
            display:flex;
            gap:12px;
            margin-top:20px;
        ">

            <button type="submit"
                    class="btn-primary">
                Actualizar
            </button>

            <a href="{{ route('productos.index') }}"
               class="btn-dark">
                Cancelar
            </a>

        </div>

    </form>

</div>

@endsection