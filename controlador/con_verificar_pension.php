<?php
require_once __DIR__ . '/con_db.php';

// Si se recibe una petición de verificación por cédula
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Método no permitido';
    exit;
}

// Soporta dos tipos de petición: 'cedula' para búsqueda rápida y 'detalles_cedula' para modal
if (isset($_POST['cedula'])) {
    $ced = $_POST['cedula'];
    $stmt = $mysqli->prepare("SELECT p.*, c.primer_nombre, c.primer_apellido FROM pensionados p LEFT JOIN ciudadanos c ON p.cedula_pensionado = c.cedula WHERE p.cedula_pensionado = ? OR p.cedula_cobrador = ? LIMIT 50");
    $stmt->bind_param('ss', $ced, $ced);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 0) {
        echo '<div class="alert alert-warning">No se encontraron registros para la cédula proporcionada.</div>';
        exit;
    }

    $html = '<div class="list-group">';
    while ($row = $res->fetch_assoc()) {
        $display = htmlspecialchars(($row['primer_nombre'] ?? '') . ' ' . ($row['primer_apellido'] ?? '') );
        $display = trim($display) ?: htmlspecialchars($row['cedula_pensionado']);
        $html .= '<div class="list-group-item">';
        $html .= '<strong>' . $display . '</strong> - Pensión: ' . htmlspecialchars($row['tipo_pension']);
        $html .= ' <button class="btn btn-sm btn-link btn-detalles" data-cedula="' . htmlspecialchars($row['cedula_pensionado']) . '">Ver detalles</button>';
        $html .= '</div>';
    }
    $html .= '</div>';
    echo $html;
    exit;
}

if (isset($_POST['detalles_cedula'])) {
    $ced = $_POST['detalles_cedula'];
    $stmt = $mysqli->prepare("SELECT p.*, c.* FROM pensionados p LEFT JOIN ciudadanos c ON p.cedula_pensionado = c.cedula WHERE p.cedula_pensionado = ? LIMIT 1");
    $stmt->bind_param('s', $ced);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res->fetch_assoc();

    if (!$row) {
        echo '<div class="alert alert-warning">Detalles no encontrados.</div>';
        exit;
    }

    $html = '<dl class="row">';
    foreach ($row as $k => $v) {
        $html .= '<dt class="col-sm-4">' . htmlspecialchars($k) . '</dt>';
        $html .= '<dd class="col-sm-8">' . htmlspecialchars($v) . '</dd>';
    }
    $html .= '</dl>';
    echo $html;
    exit;
}

echo '<div class="alert alert-danger">Parámetros inválidos.</div>';

?>
