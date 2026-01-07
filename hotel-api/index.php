<?php
// URL de la API (ajustar si es necesario)
$url_api = (isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]" . dirname($_SERVER['PHP_SELF']) . "/mi_api.php";
// Codificamos los espacios en la URL para evitar el error 400 Bad Request
$url_api = str_replace(' ', '%20', $url_api);

// Obtenemos las reservas a través de la API
$json_reservas = @file_get_contents($url_api);
if ($json_reservas === false) {
    $error_api = "No se pudo conectar con la API.";
    $reservas = [];
} else {
    $reservas = json_decode($json_reservas, true);
    if (!is_array($reservas)) {
        $error_api = "La API no devolvió datos válidos.";
        $reservas = [];
    }
}

// Estadísticas rápidas
$total = count($reservas);
$hoy = date('Y-m-d');

// Contamos las reservas que están por venir
$proximas = count(array_filter($reservas, fn($res) => isset($res['fecha_entrada']) && $res['fecha_entrada'] >= $hoy));
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Mil y una Noches - Panel de Control</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="contenedor">
        <div class="cabecera">
            <h1>Mil y una Noches</h1>
            <p>Juan y Joel</p>
        </div>

        <?php if (isset($error_api)): ?>
            <div class="alerta">
                <?= htmlspecialchars($error_api) ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['mensaje'])): ?>
            <div class="alerta alerta-exito">
                <?= htmlspecialchars($_GET['mensaje']) ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="alerta">
                <?= htmlspecialchars($_GET['error']) ?>
            </div>
        <?php endif; ?>

        <div class="estadisticas">
            <div class="tarjeta-estadistica">
                <h3><?= $total ?></h3>
                <p>Total Reservas</p>
            </div>
            <div class="tarjeta-estadistica">
                <h3><?= $proximas ?></h3>
                <p>Próximas Estancias</p>
            </div>
        </div>

        <div class="tarjeta">
            <div class="tarjeta-acciones">
                <a href="reservas/nueva_reserva.php" class="boton boton-principal">+ Nueva Reserva</a>
                <a href="clientes/lista_clientes.php" class="boton boton-borde">Gestionar Clientes</a>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Huésped</th>
                            <th>Habitación</th>
                            <th>Entrada</th>
                            <th>Estado</th>
                            <th class="th-acciones">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reservas as $r): ?>
                            <tr>
                                <td>
                                    <div class="nombre-cliente">
                                        <?= htmlspecialchars($r['cliente']) ?>
                                    </div>
                                    <div class="id-cliente">ID #<?= $r['id'] ?></div>
                                </td>
                                <td>
                                    <div>Hab. <?= $r['habitacion'] ?></div>
                                    <div class="tipo-habitacion">
                                        <?= htmlspecialchars($r['tipo']) ?>
                                    </div>
                                </td>
                                <td><?= date('d M, Y', strtotime($r['fecha_entrada'])) ?></td>
                                <td><span class="etiqueta"><?= ucfirst($r['estado']) ?></span></td>
                                <td class="td-acciones">
                                    <a href="reservas/editar_reserva.php?id=<?= $r['id'] ?>"
                                        class="boton boton-pequeno boton-borde">Editar</a>
                                    <a href="reservas/eliminar_reserva.php?id=<?= $r['id'] ?>"
                                        class="boton boton-pequeno boton-borde boton-eliminar"
                                        onclick="return confirm('¿Eliminar esta reserva?')">Borrar</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>