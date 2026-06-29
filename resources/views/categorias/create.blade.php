@extends('layouts.ferregest')

@section('contenido')

<h2 class="section-title">
    Nueva Categoría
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

    <form action="{{ route('categorias.store') }}"
          method="POST">

        @csrf

        <label>
            Nombre de la Categoría
        </label>

        <input type="text"
               name="nombre"
               value="{{ old('nombre') }}"
               placeholder="Ej. Herramientas"
               required>

        <label>
            Descripción
        </label>

        <textarea name="descripcion"
                  rows="5"
                  placeholder="Descripción de la categoría">{{ old('descripcion') }}</textarea>

        <div style="
            display:flex;
            gap:12px;
            margin-top:20px;
        ">

            <button type="submit"
                    class="btn-primary">
                Guardar
            </button>

            <a href="{{ route('categorias.index') }}"
               class="btn-dark">
                Cancelar
            </a>

        </div>

    </form>

</div>

@endsection