@extends('layouts.ferregest')

@section('contenido')

<h2 class="section-title">
    Editar Proveedor
</h2>

@if ($errors->any())

    <div style="
        background:#fee2e2;
        color:#b91c1c;
        padding:15px;
        border-radius:8px;
        margin-bottom:20px;
    ">

        <ul>

            @foreach ($errors->all() as $error)

                <li>• {{ $error }}</li>

            @endforeach

        </ul>

    </div>

@endif

<div class="card">

    <form action="{{ route('proveedores.update', $proveedor->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <label>
            Nombre del Proveedor
        </label>

        <input type="text"
               name="nombre"
               value="{{ old('nombre', $proveedor->nombre) }}"
               required>

        <label>
            RUC
        </label>

        <input type="text"
               name="ruc"
               value="{{ old('ruc', $proveedor->ruc) }}">

        <label>
            Teléfono
        </label>

        <input type="text"
               name="telefono"
               value="{{ old('telefono', $proveedor->telefono) }}">

        <label>
            Correo Electrónico
        </label>

        <input type="email"
               name="correo"
               value="{{ old('correo', $proveedor->correo) }}">

        <label>
            Dirección
        </label>

        <input type="text"
               name="direccion"
               value="{{ old('direccion', $proveedor->direccion) }}">

        <div style="
            display:flex;
            gap:12px;
            margin-top:20px;
        ">

            <button type="submit"
                    class="btn-primary">
                Actualizar
            </button>

            <a href="{{ route('proveedores.index') }}"
               class="btn-dark">
                Cancelar
            </a>

        </div>

    </form>

</div>

@endsection