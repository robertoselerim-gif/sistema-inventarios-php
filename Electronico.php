<?php
require_once 'Producto.php';

/**
 * Clase derivada Electronico
 * Hereda de Producto y añade la propiedad específica de meses de garantía.
 */
class Electronico extends Producto {
    private int $mesesGarantia;

    public function __construct(string $codigo, string $nombre, float $precio, int $cantidadStock, int $mesesGarantia) {
        // Llama al constructor de la clase padre (Producto)
        parent::__construct($codigo, $nombre, $precio, $cantidadStock);
        $this->mesesGarantia = $mesesGarantia;
    }

    // Implementación polimórfica del método abstracto
    public function mostrarDetalle(): string {
        return "<strong>[Electrónico]</strong> {$this->nombre} (Cód: {$this->codigo}) | Precio: $" . number_format($this->precio, 2) . 
               " | Stock: {$this->cantidadStock} | Garantía: {$this->mesesGarantia} meses";
    }
}
?>
