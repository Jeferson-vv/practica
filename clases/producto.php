<?php

class Producto {
    private string $codigo;
    private string $nombre;
    private float $precio;
    private int $stock;

    private const TASA_IGV = 0.18;

    public function __construct(
        string $codigo,
        string $nombre,
        float $precio,
        int $stock = 0
    ) {
        $this->codigo = $codigo;
        $this->nombre = $nombre;
        $this->precio = $precio;
        $this->stock = $stock;
    }

    public function getCodigo(): string {
        return $this->codigo;
    }

    public function getNombre(): string {
        return $this->nombre;
    }

    public function getPrecio(): float {
        return $this->precio;
    }

    public function getStock(): int {
        return $this->stock;
    }

    public function precioConIGV(): float {
        return round(
            $this->precio * (1 + self::TASA_IGV),
            2
        );
    }

    public function haySuficienteStock(int $cantidad): bool {
        return $this->stock >= $cantidad;
    }

    public function descontarStock(int $cantidad): bool {
        if (!$this->haySuficienteStock($cantidad)) {
            return false;
        }

        $this->stock -= $cantidad;
        return true;
    }
}

?>