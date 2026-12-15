<?php
require 'config.php';
session_start();

// Vaciar todas las variables de sesión
$_SESSION = [];

// Si se utilizan cookies de sesión, destruirla en el navegador
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Destruir la sesión por completo en el servidor
session_destroy();

// Redirigir a login con mensaje informativo
header('Location: login.php?msg=logout');
exit;
