<?php
// con_db.php - conexión a la base de datos
// Ajusta las credenciales y el nombre de la base de datos según tu entorno
ini_set('display_errors', 1);
error_reporting(E_ALL);

$db_host = '127.0.0.1';
$db_user = 'root';
$db_pass = '';
$db_name = 'todo_db'; // cambia esto al nombre real de tu base de datos

$mysqli = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($mysqli->connect_errno) {
    http_response_code(500);
    echo json_encode(['error' => 'Error al conectar con la base de datos: ' . $mysqli->connect_error]);
    exit;
}

$mysqli->set_charset('utf8mb4');

?>
