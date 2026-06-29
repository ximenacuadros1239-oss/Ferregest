<?php

namespace App\Services;

class NodoAVL
{
    public $producto;
    public $izquierda = null;
    public $derecha = null;
    public $altura = 1;

    public function __construct($producto)
    {
        $this->producto = $producto;
    }
}

class ArbolAVLProducto
{
    public $raiz = null;

    private function altura($nodo)
    {
        return $nodo ? $nodo->altura : 0;
    }

    private function balance($nodo)
    {
        return $nodo ? $this->altura($nodo->izquierda) - $this->altura($nodo->derecha) : 0;
    }

    private function rotarDerecha($y)
    {
        $x = $y->izquierda;
        $t2 = $x->derecha;

        $x->derecha = $y;
        $y->izquierda = $t2;

        $y->altura = max($this->altura($y->izquierda), $this->altura($y->derecha)) + 1;
        $x->altura = max($this->altura($x->izquierda), $this->altura($x->derecha)) + 1;

        return $x;
    }

    private function rotarIzquierda($x)
    {
        $y = $x->derecha;
        $t2 = $y->izquierda;

        $y->izquierda = $x;
        $x->derecha = $t2;

        $x->altura = max($this->altura($x->izquierda), $this->altura($x->derecha)) + 1;
        $y->altura = max($this->altura($y->izquierda), $this->altura($y->derecha)) + 1;

        return $y;
    }

    public function insertar($nodo, $producto)
    {
        if (!$nodo) {
            return new NodoAVL($producto);
        }

        if ($producto->stock < $nodo->producto->stock) {
            $nodo->izquierda = $this->insertar($nodo->izquierda, $producto);
        } else {
            $nodo->derecha = $this->insertar($nodo->derecha, $producto);
        }

        $nodo->altura = 1 + max($this->altura($nodo->izquierda), $this->altura($nodo->derecha));

        $balance = $this->balance($nodo);

        if ($balance > 1 && $producto->stock < $nodo->izquierda->producto->stock) {
            return $this->rotarDerecha($nodo);
        }

        if ($balance < -1 && $producto->stock >= $nodo->derecha->producto->stock) {
            return $this->rotarIzquierda($nodo);
        }

        if ($balance > 1 && $producto->stock >= $nodo->izquierda->producto->stock) {
            $nodo->izquierda = $this->rotarIzquierda($nodo->izquierda);
            return $this->rotarDerecha($nodo);
        }

        if ($balance < -1 && $producto->stock < $nodo->derecha->producto->stock) {
            $nodo->derecha = $this->rotarDerecha($nodo->derecha);
            return $this->rotarIzquierda($nodo);
        }

        return $nodo;
    }

    public function construir($productos)
    {
        foreach ($productos as $producto) {
            $this->raiz = $this->insertar($this->raiz, $producto);
        }

        return $this->raiz;
    }

    public function convertirArray($nodo)
    {
        if (!$nodo) {
            return null;
        }

        return [
            'nombre' => $nodo->producto->nombre,
            'precio' => $nodo->producto->precio,
            'stock' => $nodo->producto->stock,
            'izquierda' => $this->convertirArray($nodo->izquierda),
            'derecha' => $this->convertirArray($nodo->derecha),
        ];
    }
}