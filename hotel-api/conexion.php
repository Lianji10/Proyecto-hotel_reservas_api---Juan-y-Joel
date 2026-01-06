<?php

/* Creedemciales para la base de datos he decidido usar variables globales en vez de un fichero externo mas sencillo */
$host = 'localhost';
$usuario = 'usuario_hotel';
$password = '12345';
$base_datos = 'hotel_reservas';

function obtenerConexion()
{
    global $host, $usuario, $password, $base_datos;
    try {
        $conexion = new PDO("mysql:host=$host;dbname=$base_datos;charset=utf8mb4", $usuario, $password);
        $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $conexion;
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Error de conexión: ' . $e->getMessage()]);
        exit();
    }
}
?>