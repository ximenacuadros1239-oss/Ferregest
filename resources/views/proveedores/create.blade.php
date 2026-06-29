@extends('layouts.ferregest')

@section('contenido')

<h2 class="section-title">
    Nuevo Proveedor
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

    <form action="{{ route('proveedores.store') }}"
          method="POST">

        @csrf

        <label>
            Nombre del Proveedor
        </label>

        <input type="text"
               name="nombre"
               value="{{ old('nombre') }}"
               placeholder="Ej. Ferretería Central"
               required>

        <label>
            RUC
        </label>

        <input type="text"
               name="ruc"
               value="{{ old('ruc') }}"
               placeholder="20123456789">

        <label>
            Teléfono
        </label>

        <input type="text"
               name="telefono"
               value="{{ old('telefono') }}"
               placeholder="987654321">

        <label>
            Correo Electrónico
        </label>

        <input type="email"
               name="correo"
               value="{{ old('correo') }}"
               placeholder="proveedor@correo.com">

        <label>
            Dirección
        </label>

        <input type="text"
               name="direccion"
               value="{{ old('direccion') }}"
               placeholder="Dirección del proveedor">

        <div style="
            display:flex;
            gap:12px;
            margin-top:20px;
        ">

            <button type="submit"
                    class="btn-primary">
                Guardar
            </button>

            <a href="{{ route('proveedores.index') }}"
               class="btn-dark">
                Cancelar
            </a>

        </div>

    </form>

</div>

@if(session('error'))
<script>
Swal.fire({
    icon: 'error',
    title: 'No se pudo registrar el proveedor',
    text: '{{ session("error") }}',
    confirmButtonColor: '#ff8500',
    confirmButtonText: 'Entendido'
});
</script>
@endif

@endsection