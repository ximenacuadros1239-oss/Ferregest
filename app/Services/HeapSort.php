<?php

namespace App\Services;

class HeapSort
{
    public function ordenar(array $productos): array
    {
        $n = count($productos);

        // Construir el Max Heap
        for ($i = intval($n / 2) - 1; $i >= 0; $i--) {
            $this->heapify($productos, $n, $i);
        }

        // Extraer elementos uno por uno
        for ($i = $n - 1; $i > 0; $i--) {

            $temp = $productos[0];
            $productos[0] = $productos[$i];
            $productos[$i] = $temp;

            $this->heapify($productos, $i, 0);
        }

        // Lo invertimos para obtener Mayor → Menor
        return array_reverse($productos);
    }

    private function heapify(array &$productos, int $n, int $i): void
    {
        $mayor = $i;

        $izquierda = 2 * $i + 1;
        $derecha   = 2 * $i + 2;

        if (
            $izquierda < $n &&
            $productos[$izquierda]->vendidos > $productos[$mayor]->vendidos
        ) {
            $mayor = $izquierda;
        }

        if (
            $derecha < $n &&
            $productos[$derecha]->vendidos > $productos[$mayor]->vendidos
        ) {
            $mayor = $derecha;
        }

        if ($mayor != $i) {

            $temp = $productos[$i];
            $productos[$i] = $productos[$mayor];
            $productos[$mayor] = $temp;

            $this->heapify($productos, $n, $mayor);
        }
    }
}