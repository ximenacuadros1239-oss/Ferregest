@extends('layouts.ferregest')

@section('contenido')

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:25px;gap:15px;flex-wrap:wrap;">

    <div>
        <h2 class="section-title" style="margin-bottom:5px;">
            Proveedores
        </h2>

        <p style="color:#6b7280;">
            Administra las empresas que abastecen productos a FerreGest.
        </p>
    </div>

    <a href="{{ route('proveedores.create') }}"
       class="btn-primary"
       style="text-decoration:none;">
        + Nuevo Proveedor
    </a>

</div>

@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="provider-grid">

    @forelse($proveedores as $proveedor)

        <div class="provider-card">

            <div class="provider-header">

                <div class="provider-icon">
                    🏢
                </div>

                <div>
                    <span class="badge">
                        Proveedor #{{ $proveedor->id }}
                    </span>

                    <h3>
                        {{ $proveedor->nombre }}
                    </h3>
                </div>

            </div>

            <div class="provider-info">

                <div>
                    <strong>RUC</strong>
                    <span>{{ $proveedor->ruc ?? 'No registrado' }}</span>
                </div>

                <div>
                    <strong>Teléfono</strong>
                    <span>{{ $proveedor->telefono ?? 'No registrado' }}</span>
                </div>

                <div>
                    <strong>Correo</strong>
                    <span>{{ $proveedor->correo ?? 'No registrado' }}</span>
                </div>

                <div>
                    <strong>Dirección</strong>
                    <span>{{ $proveedor->direccion ?? 'No registrada' }}</span>
                </div>

            </div>

            <div class="provider-actions">

                <a href="{{ route('proveedores.edit', $proveedor->id) }}"
                   class="btn-primary"
                   style="text-align:center;text-decoration:none;">
                    Editar
                </a>

                <form action="{{ route('proveedores.destroy', $proveedor->id) }}"
                      method="POST"
                      onsubmit="return confirm('¿Eliminar proveedor?')">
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
            <h3>No hay proveedores registrados</h3>

            <p style="color:#6b7280;margin-top:8px;">
                Registra proveedores para controlar el abastecimiento de productos.
            </p>
        </div>

    @endforelse

</div>

<style>
.provider-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(300px, 1fr));
    gap:22px;
}

.provider-card{
    background:white;
    border-radius:16px;
    padding:22px;
    box-shadow:0 4px 14px rgba(0,0,0,.08);
    display:flex;
    flex-direction:column;
    min-height:330px;
    transition:.2s ease;
}

.provider-card:hover{
    transform:translateY(-4px);
    box-shadow:0 8px 22px rgba(0,0,0,.12);
}

.provider-header{
    display:flex;
    gap:15px;
    align-items:center;
    margin-bottom:20px;
}

.provider-icon{
    width:60px;
    height:60px;
    border-radius:14px;
    background:#fff7ed;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:30px;
}

.provider-header h3{
    font-size:1.25rem;
    margin-top:8px;
    color:#111827;
}

.provider-info{
    display:grid;
    gap:12px;
    flex:1;
}

.provider-info div{
    padding:10px;
    background:#f9fafb;
    border-radius:10px;
}

.provider-info strong{
    display:block;
    font-size:.8rem;
    color:#6b7280;
    margin-bottom:4px;
}

.provider-info span{
    color:#111827;
    font-weight:600;
    word-break:break-word;
}

.provider-actions{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:10px;
    margin-top:20px;
}

@media(max-width:700px){
    .provider-actions{
        grid-template-columns:1fr;
    }
}
</style>

@endsection