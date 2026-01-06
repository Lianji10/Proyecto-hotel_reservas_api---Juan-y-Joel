<?php

require_once '../conexion.php';
$conexion = obtenerConexion();

/* Recogemos el id de la reserva */
$id = $_GET['id'];

/* Preparamos la consulta */
$resv = $conexion->prepare("SELECT * FROM reservas WHERE id = :id");
$resv->execute(['id' => $id]);

/* Recogemos el resultado */
$r = $resv->fetch(PDO::FETCH_ASSOC);

/* Si no existe la reserva redirigimos a la pagina principal */
if (!$r) {
    header('Location: ../index.php?error=Reserva no encontrada');
    exit();
}

/* Si el metodo es POST actualizamos la reserva */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conexion->prepare("UPDATE reservas SET fecha_entrada=:ent, fecha_salida=:sal, estado=:est WHERE id=:id");
    $stmt->execute(['ent' => $_POST['ent'], 'sal' => $_POST['sal'], 'est' => $_POST['est'], 'id' => $id]);
    header('Location: ../index.php?mensaje=Reserva actualizada');
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Editar Reserva - Hotel API</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <div class="contenedor">
        <div class="cabecera">
            <h1>Editar Reserva</h1>
            <p>ID de Reserva: #<?= htmlspecialchars($id) ?></p>
        </div>

        <div class="tarjeta">
            <form method="POST">
                <div class="formulario-grid">
                    <div class="grupo-formulario">
                        <label>Fecha de Entrada:</label>
                        <input type="date" name="ent" value="<?= htmlspecialchars($r['fecha_entrada']) ?>" required>
                    </div>
                    <div class="grupo-formulario">
                        <label>Fecha de Salida:</label>
                        <input type="date" name="sal" value="<?= htmlspecialchars($r['fecha_salida']) ?>" required>
                    </div>
                </div>

                <div class="grupo-formulario">
                    <label>Estado de la Reserva:</label>
                    <select name="est" required>
                        <option value="pendiente" <?= $r['estado'] == 'pendiente' ? 'selected' : '' ?>>Pendiente</option>
                        <option value="confirmada" <?= $r['estado'] == 'confirmada' ? 'selected' : '' ?>>Confirmada
                        </option>
                        <option value="cancelada" <?= $r['estado'] == 'cancelada' ? 'selected' : '' ?>>Cancelada</option>
                        <option value="finalizada" <?= $r['estado'] == 'finalizada' ? 'selected' : '' ?>>Finalizada
                        </option>
                    </select>
                </div>

                <div class="formulario-acciones">
                    <button type="submit" class="boton boton-principal">Actualizar Cambios</button>
                    <a href="../index.php" class="boton boton-borde">Volver</a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>