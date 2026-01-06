<?php
require_once '../conexion.php';
$conexion = obtenerConexion();

/* Si el metodo es POST insertamos la reserva */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    /* Preparamos la consulta donde insertamos la reserva */
    $stmt = $conexion->prepare("INSERT INTO reservas (id_cliente, id_habitacion, fecha_entrada, fecha_salida, estado) VALUES (:cli, :hab, :ent, :sal, 'pendiente')");
    $stmt->execute(['cli' => $_POST['cli'], 'hab' => $_POST['hab'], 'ent' => $_POST['ent'], 'sal' => $_POST['sal']]);
    /* Redirigimos a la pagina principal */
    header('Location: ../index.php');
    exit();
}

/* Recogemos todos los clientes y habitaciones */
$clientes = $conexion->query("SELECT * FROM clientes")->fetchAll(PDO::FETCH_ASSOC);
$habitaciones = $conexion->query("SELECT * FROM habitaciones")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Nueva Reserva - Hotel API</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <div class="contenedor">
        <div class="cabecera">
            <h1>Nueva Reserva</h1>
            <p>Registro de Estancia</p>
        </div>

        <div class="tarjeta">
            <form method="POST">
                <div class="grupo-formulario">
                    <label>Cliente:</label>
                    <select name="cli" required>
                        <?php foreach ($clientes as $c): ?>
                            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="grupo-formulario">
                    <label>Habitación:</label>
                    <select name="hab" required>
                        <?php foreach ($habitaciones as $h): ?>
                            <option value="<?= $h['id'] ?>">Habitación <?= htmlspecialchars($h['numero']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="formulario-grid">
                    <div class="grupo-formulario">
                        <label>Fecha de Entrada:</label>
                        <input type="date" name="ent" required>
                    </div>
                    <div class="grupo-formulario">
                        <label>Fecha de Salida:</label>
                        <input type="date" name="sal" required>
                    </div>
                </div>

                <div class="formulario-acciones">
                    <button type="submit" class="boton boton-principal">Guardar Reserva</button>
                    <a href="../index.php" class="boton boton-borde">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>