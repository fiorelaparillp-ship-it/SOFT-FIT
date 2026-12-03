<?php
// SoftFit - API de planes de membresía para la app de socios
// Ubicación: /api/planes.php  ->  https://soft-fit.onrender.com/api/planes.php
ini_set('display_errors', 0);
header('Content-Type: application/json; charset=utf-8');

/** @var mysqli $conexion */
include("../includes/conexion.php");

// Devuelve [nombre_de_columna, valor] de la primera columna que exista y tenga datos
function primero($fila, $claves) {
    foreach ($claves as $c) {
        if (array_key_exists($c, $fila) && $fila[$c] !== null && trim((string)$fila[$c]) !== '') {
            return [$c, $fila[$c]];
        }
    }
    return [null, null];
}

function textoDuracion($clave, $valor) {
    if ($valor === null) return '';
    if (!is_numeric($valor)) return trim((string)$valor);          // ya viene como texto, p. ej. "3 meses"
    $n = (int)$valor;
    if ($clave !== null && stripos($clave, 'mes') !== false) {
        return $n . ($n == 1 ? ' mes' : ' meses');
    }
    if ($n >= 28 || ($clave !== null && stripos($clave, 'dia') !== false)) {   // se interpreta como días
        if ($n % 365 == 0) { $a = $n / 365; return $a . ($a == 1 ? ' año' : ' años'); }
        if ($n % 30 == 0)  { $m = $n / 30;  return $m . ($m == 1 ? ' mes' : ' meses'); }
        return $n . ($n == 1 ? ' día' : ' días');
    }
    return $n . ($n == 1 ? ' mes' : ' meses');                      // número pequeño: se asume meses
}

try {
    $res = mysqli_query($conexion, "SELECT * FROM planes_membresia");
    if (!$res) throw new Exception('consulta');

    $planes = [];
    while ($f = mysqli_fetch_assoc($res)) {
        // Omite planes inactivos si la tabla tiene una columna de estado
        [$ce, $estado] = primero($f, ['estado', 'activo', 'activa', 'habilitado']);
        if ($estado !== null && preg_match('/^(0|no|inactiv|desactiv|deshabilit|baja)/i', trim((string)$estado))) {
            continue;
        }

        [, $nombre]  = primero($f, ['nombre', 'nombre_plan', 'plan', 'titulo', 'tipo']);
        [, $desc]    = primero($f, ['descripcion', 'detalle', 'observaciones']);
        [, $precioV] = primero($f, ['precio', 'costo', 'monto', 'valor', 'precio_plan']);
        [$cd, $durV] = primero($f, ['duracion_dias', 'dias', 'duracion', 'meses', 'duracion_meses']);
        [, $benef]   = primero($f, ['beneficios', 'incluye', 'caracteristicas']);

        $precio = null;
        if ($precioV !== null) {
            $limpio = preg_replace('/[^0-9.]/', '', str_replace(',', '.', (string)$precioV));
            if ($limpio !== '' && is_numeric($limpio)) $precio = (float)$limpio;
        }

        $lista = [];
        if ($benef !== null) {
            foreach (preg_split('/[\r\n;|]+/', (string)$benef) as $b) {
                $b = trim($b);
                if ($b !== '') $lista[] = $b;
            }
        }

        $planes[] = [
            'id'          => isset($f['id']) ? (int)$f['id'] : 0,
            'nombre'      => $nombre !== null ? trim((string)$nombre) : ('Plan ' . ($f['id'] ?? '')),
            'precio'      => $precio,
            'duracion'    => textoDuracion($cd, $durV),
            'descripcion' => ($desc !== null && $desc !== $nombre) ? trim((string)$desc) : '',
            'beneficios'  => $lista
        ];
    }

    // Del más económico al más caro (los que no tienen precio, al final)
    usort($planes, function ($a, $b) {
        if ($a['precio'] === null) return 1;
        if ($b['precio'] === null) return -1;
        return $a['precio'] <=> $b['precio'];
    });

    echo json_encode(['ok' => true, 'planes' => $planes]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'mensaje' => 'No se pudieron cargar los planes.']);
}