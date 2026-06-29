@extends('layouts.ferregest')

@section('contenido')

<style>
.personal-title{
    font-size:24px;
    font-weight:600;
    text-transform:uppercase;
    color:#2f3e52;
    margin-bottom:25px;
}

.personal-form label{
    font-size:13px;
    font-weight:500;
    text-transform:uppercase;
    letter-spacing:.5px;
    color:#5b6575;
}

.personal-form input,
.personal-form select{
    font-size:15px;
    font-weight:400;
}
</style>

<h2 class="personal-title">
    Registro de Personal
</h2>

@if ($errors->any())
    <div style="background:#fee2e2;color:#b91c1c;padding:15px;border-radius:8px;margin-bottom:20px;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>• {{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card">
    <div class="personal-form">
        <form action="{{ route('vendedores.store') }}" method="POST">
            @csrf
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">

                <div>
                    <label>Nombres y Apellidos</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Nombre completo" required>
                </div>

                <div>
                    <label>Documento de Identidad</label>
                    <input type="text" name="documento" value="{{ old('documento') }}" placeholder="DNI o documento" required>
                </div>

                <div>
                    <label>Correo Electrónico</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="correo@ferregest.com" required>
                </div>

                <div>
                    <label>Cargo o Rol Asignado</label>
                    <select name="role_id" required>
                        <option value="">Seleccione rol</option>
                        <option value="1">Administrador</option>
                        <option value="2">Vendedor</option>
                    </select>
                </div>
                <div style="grid-column:1 / -1;">
                    <label>Contraseña de Acceso</label>
                    <input type="password" name="password" placeholder="Mínimo 8 caracteres" required>
                </div>

            </div>

            <div style="display:flex;gap:12px;margin-top:25px;">
                <button type="submit" class="btn-primary">
                    Registrar Personal
                </button>
                <a href="{{ route('vendedores.index') }}" class="btn-dark">
                    Cancelar
                </a>
            </div>

        </form>

    </div>

</div>

@endsection