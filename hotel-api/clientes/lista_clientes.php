<?php
require_once '../conexion.php';
$conexion = obtenerConexion();

//Consulta donde obtenemos todos los clientes ordenados por nombre
$clientes = $conexion->query("SELECT * FROM clientes ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Gestión de Clientes - Hotel API</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <div class="contenedor">
        <div class="cabecera">
            <h1>Huéspedes</h1>
            <p>Directorio de Clientes</p>
        </div>

        <!-- Si existe un mensaje lo mostramos -->
        <?php if (isset($_GET['mensaje'])): ?>
            <div class="alerta alerta-exito">
                <?= htmlspecialchars($_GET['mensaje']) ?>
            </div>
        <?php endif; ?>

        <!-- Si existe un error lo mostramos -->
        <?php if (isset($_GET['error'])): ?>
            <div class="alerta">
                <?= htmlspecialchars($_GET['error']) ?>
            </div>
        <?php endif; ?>

        <div class="tarjeta">
            <!-- Botones de acciones -->
            <div class="tarjeta-acciones">
                <a href="nuevo_cliente.php" class="boton boton-principal">+ Añadir Huésped</a>
                <a href="../index.php" class="boton boton-borde">Volver al Panel</a>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Nombre Completo</th>
                            <th>Contacto</th>
                            <th class="th-acciones">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Recorremos todos los clientes y los mostramos-->
                        <?php foreach ($clientes as $c): ?>
                            <tr>
                                <td>
                                    <div class="nombre-cliente">
                                        <?= htmlspecialchars($c['nombre']) ?>
                                    </div>
                                    <div class="id-cliente">Huésped #<?= $c['id'] ?></div>
                                </td>
                                <td>
                                    <div class="email-cliente">
                                        <?= htmlspecialchars($c['email'] ?: 'Sin email') ?>
                                    </div>
                                </td>
                                <td class="td-acciones">
                                    <a href="editar_cliente.php?id=<?= $c['id'] ?>"
                                        class="boton boton-pequeno boton-borde">Editar</a>
                                    <a href="eliminar_cliente.php?id=<?= $c['id'] ?>"
                                        class="boton boton-pequeno boton-borde boton-eliminar"
                                        onclick="return confirm('¿Eliminar cliente?')">Borrar</a>
                                </td>
                            </tr>

                            <!-- Con el endforeach cerramos el bucle y no tenemos que estar haciendo echos sin parar -->
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>