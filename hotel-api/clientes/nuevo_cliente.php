<?php
require_once '../conexion.php';
$conexion = obtenerConexion();

/*Si el metodo es POST insertamos el cliente en la tabla clientes*/
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $conexion->prepare("INSERT INTO clientes (nombre, email) VALUES (:nom, :ema)");
        $stmt->execute(['nom' => $_POST['nom'], 'ema' => $_POST['ema']]);
        header('Location: lista_clientes.php?mensaje=Cliente registrado con éxito');
        exit();
    } catch (PDOException $e) {
        // Error 23000 es violación de integridad (duplicado)
        if ($e->getCode() == 23000) {
            header('Location: lista_clientes.php?error=El correo electrónico ya está registrado');
        } else {
            header('Location: lista_clientes.php?error=Error al registrar cliente: ' . $e->getMessage());
        }
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Nuevo Cliente - Hotel API</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <div class="contenedor">
        <div class="cabecera">
            <h1>Registrar Cliente</h1>
            <p>Nuevo Perfil de Huésped</p>
        </div>

        <div class="tarjeta">
            <form method="POST">
                <div class="grupo-formulario">
                    <label>Nombre Completo:</label>
                    <input type="text" name="nom" placeholder="Ej: Juan Pérez" required>
                </div>
                <div class="grupo-formulario">
                    <label>Correo Electrónico:</label>
                    <input type="email" name="ema" placeholder="nombre@ejemplo.com">
                </div>

                <div class="formulario-acciones">
                    <button type="submit" class="boton boton-principal">Crear Huésped</button>
                    <a href="lista_clientes.php" class="boton boton-borde">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>