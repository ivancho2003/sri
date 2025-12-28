<?php
require 'spout/src/Spout/Autoloader/autoload.php';
use Box\Spout\Writer\Common\Creator\WriterEntityFactory;

include 'conexion1.php';

// Obtener los filtros
$tipo = isset($_GET['tipo']) ? $_GET['tipo'] : '';
$estado = isset($_GET['estado']) ? $_GET['estado'] : '';
$fecha_inicio = isset($_GET['fecha_inicio']) ? $_GET['fecha_inicio'] : '';
$fecha_fin = isset($_GET['fecha_fin']) ? $_GET['fecha_fin'] : '';

// Crear consulta SQL con filtros
$conexion = new mysqli($servidor, $nombre, $clave, $base);
$sql = "SELECT t.id, t.tipo, t.fecha, t.monto, t.estado, 
        CASE WHEN t.tipo = 'Cuenta por Cobrar' THEN c.nombre ELSE p.nombre END AS nombre 
        FROM transacciones t 
        LEFT JOIN clientes c ON t.cliente_id = c.id 
        LEFT JOIN proveedores p ON t.proveedor_id = p.id 
        WHERE 1=1";

if ($tipo) {
    $sql .= " AND t.tipo = '$tipo'";
}
if ($estado) {
    $sql .= " AND t.estado = '$estado'";
}
if ($fecha_inicio && $fecha_fin) {
    $sql .= " AND t.fecha BETWEEN '$fecha_inicio' AND '$fecha_fin'";
}

$result = $conexion->query($sql);

// Crear el archivo Excel con Spout
$writer = WriterEntityFactory::createXLSXWriter();
$writer->openToBrowser('Reporte_Cuentas_Cobrar_Pagar.xlsx');

// Agregar encabezados
$encabezados = [
    WriterEntityFactory::createCell('ID'),
    WriterEntityFactory::createCell('Tipo'),
    WriterEntityFactory::createCell('Cliente/Proveedor'),
    WriterEntityFactory::createCell('Fecha'),
    WriterEntityFactory::createCell('Monto'),
    WriterEntityFactory::createCell('Estado')
];
$writer->addRow(WriterEntityFactory::createRow($encabezados));

// Agregar datos de las transacciones
while ($transaccion = $result->fetch_assoc()) {
    $fila = [
        WriterEntityFactory::createCell($transaccion['id']),
        WriterEntityFactory::createCell($transaccion['tipo']),
        WriterEntityFactory::createCell($transaccion['nombre']),
        WriterEntityFactory::createCell($transaccion['fecha']),
        WriterEntityFactory::createCell(number_format($transaccion['monto'], 2)),
        WriterEntityFactory::createCell($transaccion['estado'])
    ];
    $writer->addRow(WriterEntityFactory::createRow($fila));
}

$writer->close();
exit();
?>