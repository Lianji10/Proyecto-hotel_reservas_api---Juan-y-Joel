<?php
require_once 'conexion.php';
// Headers
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

$conexion = obtenerConexion();
$metodo = $_SERVER['REQUEST_METHOD'];

// Autenticación básica para cambios
if ($metodo !== 'GET') {
    if (
        !isset($_SERVER['PHP_AUTH_USER']) || !isset($_SERVER['PHP_AUTH_PW']) ||
        $_SERVER['PHP_AUTH_USER'] !== 'usuario' || $_SERVER['PHP_AUTH_PW'] !== 'password'
    ) {
        header('WWW-Authenticate: Basic realm="API Hotel"');
        http_response_code(401);
        echo json_encode(['error' => 'Autenticación incorrecta']);
        exit();
    }
}
// Switch para el metodo
switch ($metodo) {
    case 'GET':
        if (isset($_GET['id'])) {
            $sql = "SELECT r.*, c.nombre AS cliente, h.numero AS habitacion, th.nombre AS tipo 
                    FROM reservas r 
                    JOIN clientes c ON r.id_cliente = c.id 
                    JOIN habitaciones h ON r.id_habitacion = h.id 
                    JOIN tipos_habitacion th ON h.id_tipo_habitacion = th.id
                    WHERE r.id = :id";
            $stmt = $conexion->prepare($sql);
            $stmt->execute(['id' => $_GET['id']]);
            echo json_encode($stmt->fetch(PDO::FETCH_ASSOC) ?: ['error' => 'No encontrado']);
        } else {
            $sql = "SELECT r.*, c.nombre AS cliente, h.numero AS habitacion, th.nombre AS tipo 
                    FROM reservas r 
                    JOIN clientes c ON r.id_cliente = c.id 
                    JOIN habitaciones h ON r.id_habitacion = h.id 
                    JOIN tipos_habitacion th ON h.id_tipo_habitacion = th.id
                    ORDER BY r.creado_en DESC";
            echo json_encode($conexion->query($sql)->fetchAll(PDO::FETCH_ASSOC));
        }
        break;

    case 'POST':
        try {
            $input = file_get_contents('php://input');
            $d = json_decode($input, true);

            if (!$d) {
                http_response_code(400);
                echo json_encode(['error' => 'Datos inválidos o vacíos']);
                exit();
            }

            $sql = "INSERT INTO reservas (id_cliente, id_habitacion, fecha_entrada, fecha_salida) VALUES (:cli, :hab, :ent, :sal)";
            $stmt = $conexion->prepare($sql);
            $stmt->execute([
                'cli' => $d['id_cliente'],
                'hab' => $d['id_habitacion'],
                'ent' => $d['fecha_entrada'],
                'sal' => $d['fecha_salida']
            ]);

            http_response_code(201);
            echo json_encode(['mensaje' => 'Reserva creada', 'id' => $conexion->lastInsertId()]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Error al insertar: ' . $e->getMessage()]);
        }
        break;

    case 'PUT':
        $d = json_decode(file_get_contents('php://input'), true);
        $stmt = $conexion->prepare("UPDATE reservas SET estado = :est WHERE id = :id");
        $stmt->execute(['est' => $d['estado'], 'id' => $d['id']]);
        echo json_encode(['mensaje' => 'Actualizado']);
        break;

    case 'DELETE':
        $d = json_decode(file_get_contents('php://input'), true);
        $stmt = $conexion->prepare("DELETE FROM reservas WHERE id = :id");
        $stmt->execute(['id' => $d['id']]);
        echo json_encode(['mensaje' => 'Eliminado']);
        break;
}
?>