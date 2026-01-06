<?php
require_once '../conexion.php';
$conexion = obtenerConexion();

//Si existe el id eliminamos el cliente de la tabla clientes
if (isset($_GET['id'])) {
    $conexion->query("DELETE FROM clientes WHERE id=" . $_GET['id']);
}

//Redirigimos a la lista de clientes
header('Location: lista_clientes.php');
exit();
?>