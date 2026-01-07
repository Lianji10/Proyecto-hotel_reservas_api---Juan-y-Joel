<?php
require_once '../conexion.php';
$conexion = obtenerConexion();

/* Si el metodo es POST insertamos la reserva via API */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // URL de la API
    $url_api = (isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]" . dirname(dirname($_SERVER['PHP_SELF'])) . "/mi_api.php";
    $url_api = str_replace(' ', '%20', $url_api);

    // Datos para la API
    $datos = [
        'id_cliente' => $_POST['cli'],
        'id_habitacion' => $_POST['hab'],
        'fecha_entrada' => $_POST['ent'],
        'fecha_salida' => $_POST['sal']
    ];

    // Llamada cURL a la API con Autenticación Básica
    $ch = curl_init($url_api);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($datos));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_USERPWD, "usuario:password"); // Credenciales según mi_api.php logic

    $respuesta = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $res_data = json_decode($respuesta, true);

    if ($http_code === 201) {
        /* Redirigimos con éxito */
        header('Location: ../index.php?mensaje=Reserva creada correctamente');
    } else {
        /* Redirigimos con error */
        $msg = isset($res_data['error']) ? $res_data['error'] : 'Error desconocido al crear reserva';
        header('Location: ../index.php?error=' . urlencode($msg));
    }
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