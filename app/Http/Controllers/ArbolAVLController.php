<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Services\ArbolAVLProducto;

class ArbolAVLController extends Controller
{
    public function index()
    {
        $productos = Producto::where('estado', 'activo')->get();

        $arbol = new ArbolAVLProducto();
        $raiz = $arbol->construir($productos);

        $datosArbol = $arbol->convertirArray($raiz);

        return view('arbol.avl', compact('datosArbol'));
    }
}
