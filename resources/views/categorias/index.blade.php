@extends('layouts.ferregest')

@section('contenido')

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:25px;gap:15px;flex-wrap:wrap;">
    <div>
        <h2 class="section-title" style="margin-bottom:5px;">
            Categorías
        </h2>
        <p style="color:#6b7280;">
            Organiza los productos de la ferretería por grupos.
        </p>
    </div>

    <a href="{{ route('categorias.create') }}" class="btn-primary" style="text-decoration:none;">
        + Nueva Categoría
    </a>
</div>

@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="category-grid">

    @forelse($categorias as $categoria)

        <div class="category-card">

            <div class="category-icon">
                🔧
            </div>

            <div class="category-content">
                <span class="badge">
                    Categoría #{{ $categoria->id }}
                </span>

                <h3>
                    {{ $categoria->nombre }}
                </h3>

                <p>
                    {{ $categoria->descripcion ?? 'Sin descripción registrada.' }}
                </p>
            </div>

            <div class="category-actions">

                <a href="{{ route('categorias.edit', $categoria->id) }}"
                   class="btn-primary"
                   style="text-align:center;text-decoration:none;">
                    Editar
                </a>

                <form action="{{ route('categorias.destroy', $categoria->id) }}"
                      method="POST"
                      onsubmit="return confirm('¿Eliminar categoría?')">
                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="btn-danger"
                            style="width:100%;">
                        Eliminar
                    </button>
                </form>

            </div>

        </div>

    @empty

        <div class="card" style="text-align:center;padding:40px;">
            <h3>No hay categorías registradas</h3>
            <p style="color:#6b7280;margin-top:8px;">
                Crea una categoría para clasificar tus productos.
            </p>
        </div>

    @endforelse

</div>

<style>
.category-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(260px, 1fr));
    gap:22px;
}

.category-card{
    background:white;
    border-radius:16px;
    padding:22px;
    box-shadow:0 4px 14px rgba(0,0,0,.08);
    display:flex;
    flex-direction:column;
    min-height:260px;
    transition:.2s ease;
}

.category-card:hover{
    transform:translateY(-4px);
    box-shadow:0 8px 22px rgba(0,0,0,.12);
}

.category-icon{
    width:60px;
    height:60px;
    border-radius:14px;
    background:#fff7ed;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:30px;
    margin-bottom:15px;
}

.category-content{
    flex:1;
}

.category-content h3{
    font-size:1.3rem;
    margin:12px 0 8px;
    color:#111827;
}

.category-content p{
    color:#6b7280;
    line-height:1.5;
    font-size:.95rem;
}

.category-actions{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:10px;
    margin-top:20px;
}

@media(max-width:700px){
    .category-actions{
        grid-template-columns:1fr;
    }
}
</style>

@endsection