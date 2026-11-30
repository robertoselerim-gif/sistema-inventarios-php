<?php
require_once 'Producto.php';

/**
 * Clase derivada Alimento
 * Hereda de Producto y añade la propiedad específica de fecha de caducidad.
 */
class Alimento extends Producto {
    private string $fechaCaducidad;

    public function __construct(string $codigo, string $nombre, float $precio, int $cantidadStock, string $fechaCaducidad) {
        parent::__construct($codigo, $nombre, $precio, $cantidadStock);
        $this->fechaCaducidad = $fechaCaducidad;
    }

    // Implementación polimórfica del método abstracto
    public function mostrarDetalle(): string {
        return "<strong>[Alimento]</strong> {$this->nombre} (Cód: {$this->codigo}) | Precio: $" . number_format($this->precio, 2) . 
               " | Stock: {$this->cantidadStock} | Caducidad: {$this->fechaCaducidad}";
    }
}
?>
