<?php
// URL de la API
$url_api = (isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]" . dirname(dirname($_SERVER['PHP_SELF'])) . "/mi_api.php";
$url_api = str_replace(' ', '%20', $url_api);

/* Recogemos el id de la reserva */
$id = $_GET['id'];

/* Obtenemos los datos de la reserva vía API (GET con id) */
$json_resv = file_get_contents($url_api . "?id=" . $id);
$r = json_decode($json_resv, true);

/* Si no existe la reserva o hay error redirigimos */
if (!$r || isset($r['error'])) {
    header('Location: ../index.php?error=Reserva no encontrada');
    exit();
}

/* Si el metodo es POST actualizamos la reserva vía API (PUT) */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = [
        'id' => $id,
        'estado' => $_POST['est']
        // Nota: mi_api.php actual solo permite actualizar el estado en el caso 'PUT'
    ];

    $ch = curl_init($url_api);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($datos));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_USERPWD, "usuario:password");

    $respuesta = curl_exec($ch);
    curl_close($ch);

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