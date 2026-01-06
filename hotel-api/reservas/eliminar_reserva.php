<?php
require_once '../conexion.php';
$conexion = obtenerConexion();

/* Si existe el id de la reserva */
if (isset($_GET['id'])) {
    /* Preparamos la consulta donde eliminamos la reserva  si el id es el mismo que el de la reserva que se envia por GET */
    $stmt = $conexion->prepare("DELETE FROM reservas WHERE id = :id");
    $stmt->execute(['id' => $_GET['id']]);
}

/* Redirigimos a la pagina principal */
header('Location: ../index.php');
exit();
?>