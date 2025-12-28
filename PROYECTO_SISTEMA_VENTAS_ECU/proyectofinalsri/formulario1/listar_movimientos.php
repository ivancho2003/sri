<?php
include 'conexion1.php';

$conexion = new mysqli($servidor, $nombre, $clave, $base);
$movimientos = $conexion->query("
    SELECT k.fecha, p.nombre AS producto, k.tipo_movimiento, k.cantidad, 
           k.costo_unitario, k.saldo, k.saldo_valor 
    FROM kardex k 
    JOIN productos p ON k.producto_id = p.id 
    ORDER BY k.fecha DESC
");

while ($movimiento = $movimientos->fetch_assoc()) {
    $badgeClass = $movimiento['tipo_movimiento'] == 'entrada' ? 'badge-entrada' : 'badge-salida';
    echo "<tr>
            <td>{$movimiento['fecha']}</td>
            <td>{$movimiento['producto']}</td>
            <td><span class='badge $badgeClass'>" . ucfirst($movimiento['tipo_movimiento']) . "</span></td>
            <td>{$movimiento['cantidad']}</td>
            <td>$ {$movimiento['costo_unitario']}</td>
            <td>{$movimiento['saldo']}</td>
            <td>$ {$movimiento['saldo_valor']}</td>
        </tr>";
}
?>