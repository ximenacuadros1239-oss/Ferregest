@extends('layouts.ferregest')

@section('contenido')

<h2 class="section-title">
    Editar Vendedor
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

    <form action="{{ route('vendedores.update', $vendedor->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <label>
            Nombre Completo
        </label>

        <input type="text"
               name="name"
               value="{{ old('name', $vendedor->name) }}"
               required>

        <label>
            Correo Electrónico
        </label>

        <input type="email"
               name="email"
               value="{{ old('email', $vendedor->email) }}"
               required>

        <label>
            Nueva Contraseña
        </label>

        <input type="password"
               name="password">

        <small style="color:#6b7280;">
            Dejar vacío para mantener la contraseña actual.
        </small>

        <div style="
            display:flex;
            gap:12px;
            margin-top:20px;
        ">

            <button type="submit"
                    class="btn-primary">
                Actualizar
            </button>

            <a href="{{ route('vendedores.index') }}"
               class="btn-dark">
                Cancelar
            </a>

        </div>

    </form>

</div>

@endsection