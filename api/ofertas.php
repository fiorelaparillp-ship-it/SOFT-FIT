<?php
// SoftFit - API de ofertas para la app de socios
// Ubicación: /api/ofertas.php  ->  https://soft-fit.onrender.com/api/ofertas.php
ini_set('display_errors', 0);
header('Content-Type: application/json; charset=utf-8');

/** @var mysqli $conexion */
include("../includes/conexion.php");

try {
    $res = mysqli_query($conexion,
        "SELECT id, titulo, descripcion, fecha_fin
         FROM ofertas
         WHERE activa = 1 AND (fecha_fin IS NULL OR fecha_fin >= CURDATE())
         ORDER BY id DESC
         LIMIT 20");

    if (!$res) {
        throw new Exception('Error en la consulta');
    }

    $ofertas = [];
    while ($fila = mysqli_fetch_assoc($res)) {
        $ofertas[] = $fila;
    }

    echo json_encode(['ok' => true, 'ofertas' => $ofertas]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'mensaje' => 'No se pudieron cargar las ofertas.']);
}
