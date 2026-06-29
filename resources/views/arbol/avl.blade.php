@extends('layouts.ferregest')

@section('contenido')

<h2 class="section-title">
    Árbol AVL de Stock
</h2>

<div class="card">
    <p style="color:#6b7280;margin-bottom:20px;">
        Este árbol organiza los productos según su stock. Los productos con menor stock se ubican a la izquierda y los de mayor stock a la derecha.
    </p>

    <div style="display:flex;gap:20px;margin-bottom:20px;flex-wrap:wrap;">
    <span>🟢 Stock mayor a 20</span>
    <span>🟡 Stock entre 6 y 20</span>
    <span>🔴 Stock de 5 o menos</span>
</div>

    <div class="tree-container">
        <div id="tree"></div>
    </div>
</div>

<style>
.tree-container{
    width:100%;
    overflow:auto;
    padding:30px;
    background:#f9fafb;
    border-radius:14px;
}

.node{
    display:inline-block;
    padding:12px 16px;
    background:#fff7ed;
    border:2px solid #ff8500;
    border-radius:12px;
    text-align:center;
    min-width:140px;
    font-size:13px;
    font-weight:600;
}

.node strong{
    color:#111827;
}

.node span{
    color:#ff8500;
    font-weight:900;
}

.children{
    display:flex;
    justify-content:center;
    gap:35px;
    margin-top:30px;
}

.tree-node{
    text-align:center;
    position:relative;
}

#tree{
    width:max-content;
    min-width:100%;
}

.stock-verde{
    background:#ecfdf5;
    border-color:#22c55e;
}

.stock-verde span{
    color:#16a34a;
}

.stock-amarillo{
    background:#fffbeb;
    border-color:#f59e0b;
}

.stock-amarillo span{
    color:#d97706;
}

.stock-rojo{
    background:#fef2f2;
    border-color:#ef4444;
}

.stock-rojo span{
    color:#dc2626;
}

</style>

<script>
const arbol = @json($datosArbol);

function claseStock(stock){
    if(stock <= 5){
        return 'stock-rojo';
    }

    if(stock <= 20){
        return 'stock-amarillo';
    }

    return 'stock-verde';
}

function crearNodo(nodo){
    if(!nodo){
        return '';
    }

    let clase = claseStock(nodo.stock);

    return `
        <div class="tree-node">
            <div class="node ${clase}">
                <strong>${nodo.nombre}</strong><br>
                Stock: <span>${nodo.stock}</span><br>
                S/. ${parseFloat(nodo.precio).toFixed(2)}
            </div>

            <div class="children">
                ${crearNodo(nodo.izquierda)}
                ${crearNodo(nodo.derecha)}
            </div>
        </div>
    `;
}

document.getElementById('tree').innerHTML = crearNodo(arbol);
</script>

@endsection