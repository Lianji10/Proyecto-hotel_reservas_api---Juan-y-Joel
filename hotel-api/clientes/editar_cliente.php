<?php
require_once '../conexion.php';
$conexion = obtenerConexion();

//Recogemos el id del cliente
$id = $_GET['id'];

//Recogemos el cliente
$c = $conexion->query("SELECT * FROM clientes WHERE id=$id")->fetch(PDO::FETCH_ASSOC);

//Si no existe el cliente redirigimos a la lista de clientes
if (!$c) {
    header('Location: lista_clientes.php?error=Cliente no encontrado');
    exit();
}

//Si el metodo es POST actualizamos el cliente
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    //Preparamos la consulta 
    $stmt = $conexion->prepare("UPDATE clientes SET nombre=:nom, email=:ema WHERE id=:id");
    $stmt->execute(['nom' => $_POST['nom'], 'ema' => $_POST['ema'], 'id' => $id]);

    //Redirigimos a la lista de clientes
    header('Location: lista_clientes.php?mensaje=Cliente actualizado');
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Editar Cliente - Hotel API</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <div class="contenedor">
        <div class="cabecera">
            <h1>Editar Cliente</h1>
            <p>Huésped ID: #<?= htmlspecialchars($id) ?></p>
        </div>

        <div class="tarjeta">
            <form method="POST">
                <div class="grupo-formulario">
                    <label>Nombre Completo:</label>
                    <input type="text" name="nom" value="<?= htmlspecialchars($c['nombre']) ?>" required>
                </div>
                <div class="grupo-formulario">
                    <label>Correo Electrónico:</label>
                    <input type="email" name="ema" value="<?= htmlspecialchars($c['email']) ?>">
                </div>

                <div class="formulario-acciones">
                    <button type="submit" class="boton boton-principal">Actualizar Perfil</button>
                    <a href="lista_clientes.php" class="boton boton-borde">Volver</a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>