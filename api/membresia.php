<?php
// SoftFit - API para la app de socios (mysqli)
// Ubicación: /api/membresia.php  ->  https://soft-fit.onrender.com/api/membresia.php?dni=12345678
ini_set('display_errors', 0);          // para que ningún error rompa el JSON
header('Content-Type: application/json; charset=utf-8');

/** @var mysqli $conexion */
include("../includes/conexion.php");   // misma conexión que usa tu dashboard

function responder($codigo, $datos) {
    http_response_code($codigo);
    echo json_encode($datos);
    exit;
}

$dni = $_GET['dni'] ?? '';
if (!preg_match('/^\d{8}$/', $dni)) {
    responder(400, ['ok' => false, 'mensaje' => 'El DNI debe tener 8 dígitos.']);
}

try {
    // 1) Cliente por DNI
    $stmt = $conexion->prepare("SELECT id, nombre FROM clientes WHERE dni = ? LIMIT 1");
    $stmt->bind_param("s", $dni);
    $stmt->execute();
    $cliente = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$cliente) {
        responder(404, ['ok' => false, 'mensaje' => 'No se encontró un socio con ese DNI.']);
    }

    // 2) Membresía: la vigente hoy; si no hay, la que vence más tarde
    $stmt = $conexion->prepare(
        "SELECT plan_id, fecha_inicio, fecha_fin
         FROM membresias
         WHERE cliente_id = ?
         ORDER BY (CURDATE() BETWEEN fecha_inicio AND fecha_fin) DESC, fecha_fin DESC
         LIMIT 1"
    );
    $stmt->bind_param("i", $cliente['id']);
    $stmt->execute();
    $m = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$m || empty($m['fecha_fin'])) {
        responder(200, [
            'ok' => true, 'nombre' => $cliente['nombre'], 'plan' => 'Sin membresía',
            'fecha_inicio' => '', 'fecha_fin' => '',
            'estado' => 'VENCIDA', 'dias_restantes' => 0
        ]);
    }

    // 3) Nombre del plan (tabla planes_membresia): se usa la primera columna de nombre que exista
    $plan = 'Plan ' . $m['plan_id'];
    $stmt = $conexion->prepare("SELECT * FROM planes_membresia WHERE id = ? LIMIT 1");
    $stmt->bind_param("i", $m['plan_id']);
    $stmt->execute();
    $p = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if ($p) {
        foreach (['nombre', 'nombre_plan', 'plan', 'descripcion', 'tipo'] as $col) {
            if (!empty($p[$col])) { $plan = $p[$col]; break; }
        }
    }

    // 4) Estado calculado con las fechas
    $hoy    = new DateTime('today');
    $inicio = new DateTime($m['fecha_inicio']);
    $fin    = new DateTime($m['fecha_fin']);
    $dias   = (int)$hoy->diff($fin)->format('%r%a');

    if ($inicio > $hoy)     $estado = 'POR INICIAR';
    elseif ($dias < 0)      $estado = 'VENCIDA';
    elseif ($dias <= 7)     $estado = 'POR VENCER';
    else                    $estado = 'ACTIVA';

    responder(200, [
        'ok' => true,
        'nombre' => $cliente['nombre'],
        'plan' => $plan,
        'fecha_inicio' => $m['fecha_inicio'],
        'fecha_fin' => $m['fecha_fin'],
        'estado' => $estado,
        'dias_restantes' => max($dias, 0)
    ]);
} catch (Throwable $e) {
    responder(500, ['ok' => false, 'mensaje' => 'Error en el servidor. Intenta más tarde.']);
}