<?php
require_once '../conexion.php';
$conexion = obtenerConexion();

// Si existe el id eliminamos el cliente de la tabla clientes
if (isset($_GET['id'])) {
    try {
        // Usamos sentencias preparadas para mayor seguridad y robustez
        $stmt = $conexion->prepare("DELETE FROM clientes WHERE id = :id");
        $stmt->execute(['id' => $_GET['id']]);

        // Redirigimos con mensaje de éxito
        header('Location: lista_clientes.php?mensaje=Cliente eliminado correctamente');
    } catch (PDOException $e) {
        // En caso de error, redirigimos con el mensaje de error
        header('Location: lista_clientes.php?error=Error al eliminar el cliente: ' . $e->getMessage());
    }
} else {
    // Si no hay ID, volvemos a la lista
    header('Location: lista_clientes.php');
}
exit();
?>