<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Proveedor;
use App\Models\Producto;
use App\Models\Pedido;
use App\Models\Pago;
use Illuminate\Support\Facades\DB;
use App\Services\HeapSort;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCategorias = Categoria::count();
        $totalProveedores = Proveedor::count();
        $totalProductos = Producto::count();

        $pedidosPagados = Pedido::whereIn('estado', [
            'pagado',
            'preparando',
            'enviado',
            'entregado'
        ])->count();

        $pedidosPendientesPago = Pedido::where('estado', 'pendiente')->count();

        $totalVentas = Pago::sum('monto');

        return view('dashboard', compact(
            'totalProductos',
            'totalCategorias',
            'totalProveedores',
            'pedidosPagados',
            'pedidosPendientesPago',
            'totalVentas'
        ));
    }
    public function productosMasVendidos()
{
    $productos = DB::select("CALL sp_productos_mas_vendidos()");

    $heapSort = new HeapSort();

    $productosOrdenados = $heapSort->ordenar($productos);

    return view('admin.heapsort', compact('productosOrdenados'));
}

public function stockCritico()
{
    $productos = DB::select("CALL sp_productos_stock_critico()");

    return view('admin.stock_critico', compact('productos'));
}

}