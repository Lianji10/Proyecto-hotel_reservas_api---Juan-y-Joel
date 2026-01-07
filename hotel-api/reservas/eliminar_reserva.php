<?php
/* Si existe el id de la reserva */
if (isset($_GET['id'])) {
    // URL de la API
    $url_api = (isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]" . dirname(dirname($_SERVER['PHP_SELF'])) . "/mi_api.php";
    $url_api = str_replace(' ', '%20', $url_api);

    $datos = ['id' => $_GET['id']];

    // Llamada cURL a la API con metodo DELETE
    $ch = curl_init($url_api);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($datos));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_USERPWD, "usuario:password");

    $respuesta = curl_exec($ch);
    curl_close($ch);
}

/* Redirigimos a la pagina principal */
header('Location: ../index.php?mensaje=Reserva eliminada');
exit();
?>