<?php
require_once 'Inventariable.php';

/**
 * Clase abstracta Producto
 * Contiene los atributos y comportamientos base compartidos por todos los productos.
 * Implementa la interfaz Inventariable.
 */
abstract class Producto implements Inventariable {
    protected string $codigo;
    protected string $nombre;
    protected float $precio;
    protected int $cantidadStock;

    public function __construct(string $codigo, string $nombre, float $precio, int $cantidadStock) {
        $this->codigo = $codigo;
        $this->nombre = $nombre;
        $this->precio = $precio;
        $this->cantidadStock = $cantidadStock;
    }

    // Método común implementado desde la interfaz
    public function calcularValorInventario(): float {
        return $this->precio * $this->cantidadStock;
    }

    // Método abstracto: obliga a las clases hijas a definir su propia visualización
    abstract public function mostrarDetalle(): string;
}
?>
