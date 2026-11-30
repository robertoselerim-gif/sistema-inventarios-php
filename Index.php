<?php
require_once 'Electronico.php';
require_once 'Alimento.php';
require_once 'Ropa.php';

// Arreglo polimórfico: almacena instancias de distintas subclases de Producto
$inventario = [
    new Electronico("E01", "Laptop Dell Inspiron", 15500.00, 4, 12),
    new Alimento("A01", "Leche Deslactosada 1L", 28.50, 50, "20/12/2026"),
    new Ropa("R01", "Chamarra Térmica", 899.00, 15, "M"),
    new Electronico("E02", "Monitor 24 Pulgadas", 3200.00, 8, 24)
];

$valorTotalAlmacen = 0;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Gestión de Inventarios</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f4f6f9; }
        .contenedor { max-width: 800px; margin: auto; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        h1 { color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px; }
        ul { list-style-type: none; padding: 0; }
        li { background: #ecf0f1; margin: 10px 0; padding: 15px; border-left: 5px solid #3498db; border-radius: 4px; }
        .total { font-size: 1.2em; font-weight: bold; color: #27ae60; margin-top: 20px; text-align: right; }
    </style>
</head>
<body>
    <div class="contenedor">
        <h1>Reporte de Inventario (Polimorfismo en PHP)</h1>
        <ul>
            <?php foreach ($inventario as $producto): ?>
                <li>
                    <?php 
                        // Polimorfismo: PHP ejecuta el método mostrarDetalle() correspondiente a cada subclase
                        echo $producto->mostrarDetalle(); 
                        
                        // Sumamos el valor individual al total general
                        $valorSub = $producto->calcularValorInventario();
                        $valorTotalAlmacen += $valorSub;
                    ?>
                    <br><small>Valor en stock: $<?php echo number_format($valorSub, 2); ?></small>
                </li>
            <?php endforeach; ?>
        </ul>
        <div class="total">
            Valor Total del Inventario: $<?php echo number_format($valorTotalAlmacen, 2); ?>
        </div>
    </div>
</body>
</html>

