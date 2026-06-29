@extends('layouts.ferregest')

@section('contenido')

<h2 class="section-title">
    Seguimiento de Pedidos
</h2>

@forelse($pedidos as $pedido)

@php
    $estados = ['pendiente', 'pagado', 'preparando', 'enviado', 'entregado'];
    $estadoActual = array_search($pedido->estado, $estados);

    if($estadoActual === false){
        $estadoActual = 0;
    }
@endphp

<div class="card" style="margin-bottom:25px;">

    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">

        <div>
            <h3 style="font-size:1.4rem;">
                Pedido #{{ $pedido->id }}
            </h3>

            <p style="color:#6b7280;">
                Fecha: {{ $pedido->created_at->format('d/m/Y H:i') }}
            </p>
        </div>

        <div style="text-align:right;">
            <p style="color:#6b7280;">
                Total
            </p>

            <div class="price">
                S/. {{ number_format($pedido->total, 2) }}
            </div>
        </div>

    </div>

    @php
    $progreso = 0;

    if($estadoActual == 1) $progreso = 25;
    if($estadoActual == 2) $progreso = 50;
    if($estadoActual == 3) $progreso = 75;
    if($estadoActual == 4) $progreso = 100;
@endphp

<div class="estado-linea" style="--progreso: {{ $progreso / 100 }};">

        @foreach($estados as $index => $estado)

            <div class="estado-paso {{ $index <= $estadoActual ? 'activo' : '' }}">

                <div class="estado-circulo">
                    {{ $index + 1 }}
                </div>

                <span>
                    {{ ucfirst($estado) }}
                </span>

            </div>

        @endforeach

    </div>

    <div style="margin-top:20px;">
        <span class="badge">
            Estado actual: {{ ucfirst($pedido->estado) }}
        </span>
    </div>

    <a href="{{ route('pedidos.show', $pedido->id) }}"
   class="btn-primary"
   style="display:inline-block;margin-top:18px;text-decoration:none;">
    Ver detalle de compra
</a>

@if(in_array($pedido->estado, ['pendiente', 'pagado']))
<form id="cancelarForm{{ $pedido->id }}"
      action="{{ route('pedidos.cancelar', $pedido->id) }}"
      method="POST"
      style="margin-top:10px;">
    @csrf
    @method('PUT')

    <button type="button"
            class="btn-danger"
            onclick="cancelarPedido({{ $pedido->id }})">
        Cancelar pedido
    </button>
</form>
@endif

</div>

@empty

<div class="card">
    <h3>No tienes pedidos registrados</h3>
    <p style="color:#6b7280;margin-top:8px;">
        Cuando realices una compra, podrás ver aquí el avance de tu pedido.
    </p>
</div>

@endforelse

<style>
.estado-linea{
    display:flex;
    justify-content:space-between;
    align-items:center;
    position:relative;
    margin-top:35px;
    padding:0 35px;
}

.estado-linea::before{
    content:"";
    position:absolute;
    top:24px;
    left:70px;
    right:70px;
    height:4px;
    background:#d1d5db;
    z-index:0;
}

.estado-linea::after{
    content:"";
    position:absolute;
    top:24px;
    left:70px;
    width:calc((100% - 140px) * var(--progreso));
    height:4px;
    background:#ff8500;
    z-index:0;
}

.estado-paso{
    position:relative;
    z-index:1;
    text-align:center;
    color:#9ca3af;
    font-weight:700;
}

.estado-circulo{
    width:50px;
    height:50px;
    border-radius:50%;
    background:white;
    border:3px solid #d1d5db;
    color:#6b7280;
    display:flex;
    align-items:center;
    justify-content:center;
    margin:0 auto 10px;
    font-weight:900;
}

.estado-paso.activo{
    color:#ff8500;
}

.estado-paso.activo .estado-circulo{
    background:#ff8500;
    border-color:#ff8500;
    color:white;
}

@media(max-width:700px){
    .estado-linea{
        grid-template-columns:1fr;
    }
}
</style>
<script>
function cancelarPedido(id){

    Swal.fire({
        title: '¿Cancelar pedido?',
        text: 'Esta acción no se puede deshacer.',
        icon: 'warning',

        showCancelButton: true,

        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',

        confirmButtonText: 'Sí, cancelar',
        cancelButtonText: 'No'
    }).then((result)=>{

        if(result.isConfirmed){
            document.getElementById('cancelarForm'+id).submit();
        }

    });

}
</script>

@if(session('success'))
<script>
Swal.fire({
    icon:'success',
    title:'Éxito',
    text:'{{ session("success") }}',
    timer:2200,
    showConfirmButton:false
});
</script>
@endif

@endsection