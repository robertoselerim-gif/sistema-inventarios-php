<?php
/**
 * Interfaz Inventariable
 * Define el contrato obligatorio para cualquier clase que represente un artículo valorable en almacén.
 */
interface Inventariable {
    public function calcularValorInventario(): float;
}
?>
