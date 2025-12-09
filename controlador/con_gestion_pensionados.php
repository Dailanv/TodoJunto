<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/con_db.php';

$accion = isset($_POST['accion']) ? $_POST['accion'] : '';

// Helper: send plain text response for AJAX success/fail where JS expects text
function text_response($s) {
    header('Content-Type: text/plain; charset=utf-8');
    echo $s;
    exit;
}

try {
    switch ($accion) {
        case 'listarPensionados':
            $res = $mysqli->query("SELECT * FROM pensionados ORDER BY cedula_pensionado LIMIT 500");
            $html = '';
            if ($res) {
                while ($row = $res->fetch_assoc()) {
                    $id = $row['cedula_pensionado'] . '_' . $row['tipo_pension'];
                    $html .= "<tr>";
                    $html .= "<td>" . htmlspecialchars($row['nac_pensionado']) . "</td>";
                    $html .= "<td>" . htmlspecialchars($row['cedula_pensionado']) . "</td>";
                    $html .= "<td>" . htmlspecialchars($row['tipo_pension']) . "</td>";
                    $html .= "<td>" . htmlspecialchars($row['nac_cobrador']) . "</td>";
                    $html .= "<td>" . htmlspecialchars($row['cedula_cobrador']) . "</td>";
                    $html .= "<td>";
                    $html .= "<button class='btn btn-sm btn-primary' onclick=\"mostrarModalPensionado('{$id}')\">Editar</button> ";
                    $html .= "<button class='btn btn-sm btn-danger' onclick=\"eliminarPensionado('{$id}')\">Eliminar</button>";
                    $html .= "</td>";
                    $html .= "</tr>";
                }
                echo json_encode(['html' => $html]);
            } else {
                echo json_encode(['html' => '']);
            }
            break;

        case 'listarCiudadanos':
            $res = $mysqli->query("SELECT * FROM ciudadanos ORDER BY cedula LIMIT 500");
            $html = '';
            if ($res) {
                while ($row = $res->fetch_assoc()) {
                    $ced = $row['cedula'];
                    $html .= "<tr>";
                    $html .= "<td>" . htmlspecialchars($row['nacionalidad']) . "</td>";
                    $html .= "<td>" . htmlspecialchars($row['cedula']) . "</td>";
                    $html .= "<td>" . htmlspecialchars($row['primer_nombre'] . ' ' . $row['primer_apellido']) . "</td>";
                    $html .= "<td>" . htmlspecialchars($row['estado_civil']) . "</td>";
                    $html .= "<td>" . htmlspecialchars($row['fecha_nacimiento']) . "</td>";
                    $html .= "<td>" . htmlspecialchars($row['estado']) . "</td>";
                    $html .= "<td>";
                    $html .= "<button class='btn btn-sm btn-primary' onclick=\"mostrarModalCiudadano('{$ced}')\">Editar</button> ";
                    $html .= "<button class='btn btn-sm btn-danger' onclick=\"eliminarCiudadano('{$ced}')\">Eliminar</button>";
                    $html .= "</td>";
                    $html .= "</tr>";
                }
                echo json_encode(['html' => $html]);
            } else {
                echo json_encode(['html' => '']);
            }
            break;

        case 'listarTutores':
            $res = $mysqli->query("SELECT * FROM tutores ORDER BY cedula_nino LIMIT 500");
            $html = '';
            if ($res) {
                while ($row = $res->fetch_assoc()) {
                    $id = $row['cedula_nino'];
                    $html .= "<tr>";
                    $html .= "<td>" . htmlspecialchars($row['nacionalidad_tutor']) . "</td>";
                    $html .= "<td>" . htmlspecialchars($row['cedula_tutor']) . "</td>";
                    $html .= "<td>" . htmlspecialchars($row['nombre_tutor'] ?? '') . "</td>";
                    $html .= "<td>" . htmlspecialchars($row['nacionalidad_nino']) . "</td>";
                    $html .= "<td>" . htmlspecialchars($row['cedula_nino']) . "</td>";
                    $html .= "<td>" . htmlspecialchars($row['nombre_nino'] ?? '') . "</td>";
                    $html .= "<td>" . htmlspecialchars($row['parentesco']) . "</td>";
                    $html .= "<td>" . htmlspecialchars($row['fecha_asignacion']) . "</td>";
                    $html .= "<td>";
                    $html .= "<button class='btn btn-sm btn-primary' onclick=\"mostrarModalTutor('{$id}')\">Editar</button> ";
                    $html .= "<button class='btn btn-sm btn-danger' onclick=\"eliminarTutor('{$id}')\">Eliminar</button>";
                    $html .= "</td>";
                    $html .= "</tr>";
                }
                echo json_encode(['html' => $html]);
            } else {
                echo json_encode(['html' => '']);
            }
            break;

        case 'guardarPensionado':
            $nac_pensionado = $_POST['nac_pensionado'] ?? '';
            $cedula_pensionado = $_POST['cedula_pensionado'] ?? '';
            $tipo_pension = $_POST['tipo_pension'] ?? '';
            $nac_cobrador = $_POST['nac_cobrador'] ?? '';
            $cedula_cobrador = $_POST['cedula_cobrador'] ?? '';
            $pensionado_id = $_POST['pensionado_id'] ?? '';

            if ($pensionado_id) {
                // update
                $stmt = $mysqli->prepare("UPDATE pensionados SET nac_pensionado=?, cedula_pensionado=?, tipo_pension=?, nac_cobrador=?, cedula_cobrador=? WHERE CONCAT(cedula_pensionado,'_',tipo_pension)=?");
                $stmt->bind_param('ssssss', $nac_pensionado, $cedula_pensionado, $tipo_pension, $nac_cobrador, $cedula_cobrador, $pensionado_id);
                $ok = $stmt->execute();
                $stmt->close();
            } else {
                $stmt = $mysqli->prepare("INSERT INTO pensionados (nac_pensionado, cedula_pensionado, tipo_pension, nac_cobrador, cedula_cobrador) VALUES (?,?,?,?,?)");
                $stmt->bind_param('sssss', $nac_pensionado, $cedula_pensionado, $tipo_pension, $nac_cobrador, $cedula_cobrador);
                $ok = $stmt->execute();
                $stmt->close();
            }

            text_response($ok ? 'success' : 'error');
            break;

        case 'guardarCiudadano':
            $nacionalidad = $_POST['nacionalidad'] ?? '';
            $cedula = $_POST['cedula'] ?? '';
            $primer_nombre = $_POST['primer_nombre'] ?? '';
            $segundo_nombre = $_POST['segundo_nombre'] ?? '';
            $primer_apellido = $_POST['primer_apellido'] ?? '';
            $segundo_apellido = $_POST['segundo_apellido'] ?? '';
            $estado_civil = $_POST['estado_civil'] ?? '';
            $fecha_nacimiento = $_POST['fecha_nacimiento'] ?? '';
            $ciudadano_id = $_POST['ciudadano_id'] ?? '';

            if ($ciudadano_id) {
                $stmt = $mysqli->prepare("UPDATE ciudadanos SET nacionalidad=?, cedula=?, primer_nombre=?, segundo_nombre=?, primer_apellido=?, segundo_apellido=?, estado_civil=?, fecha_nacimiento=? WHERE cedula=?");
                $stmt->bind_param('sssssssss', $nacionalidad, $cedula, $primer_nombre, $segundo_nombre, $primer_apellido, $segundo_apellido, $estado_civil, $fecha_nacimiento, $ciudadano_id);
                $ok = $stmt->execute();
                $stmt->close();
            } else {
                $stmt = $mysqli->prepare("INSERT INTO ciudadanos (nacionalidad, cedula, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, estado_civil, fecha_nacimiento, estado) VALUES (?,?,?,?,?,?,?,?,1)");
                $stmt->bind_param('ssssssss', $nacionalidad, $cedula, $primer_nombre, $segundo_nombre, $primer_apellido, $segundo_apellido, $estado_civil, $fecha_nacimiento);
                $ok = $stmt->execute();
                $stmt->close();
            }

            text_response($ok ? 'success' : 'error');
            break;

        case 'guardarTutor':
            $nacionalidad_tutor = $_POST['nacionalidad_tutor'] ?? '';
            $cedula_tutor = $_POST['cedula_tutor'] ?? '';
            $nacionalidad_nino = $_POST['nacionalidad_nino'] ?? '';
            $cedula_nino = $_POST['cedula_nino'] ?? '';
            $parentesco = $_POST['parentesco'] ?? '';
            $fecha_asignacion = $_POST['fecha_asignacion'] ?? '';
            $tutor_id = $_POST['tutor_id'] ?? '';

            if ($tutor_id) {
                $stmt = $mysqli->prepare("UPDATE tutores SET nacionalidad_tutor=?, cedula_tutor=?, nacionalidad_nino=?, cedula_nino=?, parentesco=?, fecha_asignacion=? WHERE cedula_nino=?");
                $stmt->bind_param('sssssss', $nacionalidad_tutor, $cedula_tutor, $nacionalidad_nino, $cedula_nino, $parentesco, $fecha_asignacion, $tutor_id);
                $ok = $stmt->execute();
                $stmt->close();
            } else {
                $stmt = $mysqli->prepare("INSERT INTO tutores (nacionalidad_tutor, cedula_tutor, nacionalidad_nino, cedula_nino, parentesco, fecha_asignacion) VALUES (?,?,?,?,?,?)");
                $stmt->bind_param('ssssss', $nacionalidad_tutor, $cedula_tutor, $nacionalidad_nino, $cedula_nino, $parentesco, $fecha_asignacion);
                $ok = $stmt->execute();
                $stmt->close();
            }

            text_response($ok ? 'success' : 'error');
            break;

        case 'eliminarPensionado':
            $cedula_pensionado = $_POST['cedula_pensionado'] ?? '';
            $tipo_pension = $_POST['tipo_pension'] ?? '';
            $stmt = $mysqli->prepare("DELETE FROM pensionados WHERE cedula_pensionado=? AND tipo_pension=?");
            $stmt->bind_param('ss', $cedula_pensionado, $tipo_pension);
            $ok = $stmt->execute();
            $stmt->close();
            text_response($ok ? 'success' : 'error');
            break;

        case 'eliminarCiudadano':
            $ced = $_POST['cedula'] ?? '';
            $stmt = $mysqli->prepare("DELETE FROM ciudadanos WHERE cedula=?");
            $stmt->bind_param('s', $ced);
            $ok = $stmt->execute();
            $stmt->close();
            text_response($ok ? 'success' : 'error');
            break;

        case 'eliminarTutor':
            $ced = $_POST['cedula_nino'] ?? '';
            $stmt = $mysqli->prepare("DELETE FROM tutores WHERE cedula_nino=?");
            $stmt->bind_param('s', $ced);
            $ok = $stmt->execute();
            $stmt->close();
            text_response($ok ? 'success' : 'error');
            break;

        case 'obtenerPensionado':
            $ced = $_POST['cedula_pensionado'] ?? '';
            $tipo = $_POST['tipo_pension'] ?? '';
            $stmt = $mysqli->prepare("SELECT * FROM pensionados WHERE cedula_pensionado=? AND tipo_pension=? LIMIT 1");
            $stmt->bind_param('ss', $ced, $tipo);
            $stmt->execute();
            $res = $stmt->get_result();
            $row = $res->fetch_assoc();
            $stmt->close();
            echo json_encode($row ?: new stdClass());
            break;

        case 'obtenerCiudadano':
            $ced = $_POST['cedula'] ?? '';
            $stmt = $mysqli->prepare("SELECT * FROM ciudadanos WHERE cedula=? LIMIT 1");
            $stmt->bind_param('s', $ced);
            $stmt->execute();
            $res = $stmt->get_result();
            $row = $res->fetch_assoc();
            $stmt->close();
            echo json_encode($row ?: new stdClass());
            break;

        case 'obtenerTutor':
            $ced = $_POST['cedula_nino'] ?? '';
            $stmt = $mysqli->prepare("SELECT * FROM tutores WHERE cedula_nino=? LIMIT 1");
            $stmt->bind_param('s', $ced);
            $stmt->execute();
            $res = $stmt->get_result();
            $row = $res->fetch_assoc();
            $stmt->close();
            echo json_encode($row ?: new stdClass());
            break;

        case 'bloquearCiudadano':
            $ced = $_POST['cedula'] ?? '';
            $estado = $_POST['estado'] ?? '0';
            $stmt = $mysqli->prepare("UPDATE ciudadanos SET estado=? WHERE cedula=?");
            $stmt->bind_param('ss', $estado, $ced);
            $ok = $stmt->execute();
            $stmt->close();
            text_response($ok ? 'success' : 'error');
            break;

        default:
            echo json_encode(['error' => 'Acción no reconocida']);
            break;
    }
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}

?>
