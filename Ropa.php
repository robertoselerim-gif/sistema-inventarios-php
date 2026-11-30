<?php
require_once 'Producto.php';

/**
 * Clase derivada Ropa
 * Hereda de Producto y añade la propiedad específica de talla.
 */
class Ropa extends Producto {
    private string $talla;

    public function __construct(string $codigo, string $nombre, float $precio, int $cantidadStock, string $talla) {
        parent::__construct($codigo, $nombre, $precio, $cantidadStock);
        $this->talla = $talla;
    }

    // Implementación polimórfica del método abstracto
    public function mostrarDetalle(): string {
        return "<strong>[Ropa]</strong> {$this->nombre} (Cód: {$this->codigo}) | Precio: $" . number_format($this->precio, 2) . 
               " | Stock: {$this->cantidadStock} | Talla: {$this->talla}";
    }
}
?>
