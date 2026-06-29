@extends('layouts.ferregest')

@section('contenido')

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:25px;">
    <h2 class="section-title" style="margin-bottom:0;">
        Gestión del Personal
    </h2>

    <a href="{{ route('vendedores.create') }}" class="btn-primary">
        Nuevo Empleado
    </a>
</div>

@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @forelse($vendedores as $vendedor)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><strong>{{ $vendedor->name }}</strong></td>
                    <td>{{ $vendedor->email }}</td>
                    <td>
                        <a href="{{ route('vendedores.edit', $vendedor->id) }}" class="btn-primary">
                            Editar
                        </a>

                        <form action="{{ route('vendedores.destroy', $vendedor->id) }}"
                              method="POST"
                              style="display:inline;">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn-danger"
                                    onclick="return confirm('¿Eliminar vendedor?')">
                                Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align:center;">
                        No hay vendedores registrados.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection