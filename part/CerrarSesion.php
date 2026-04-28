<?php
// Evitar que las páginas se almacenen en caché
header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1.
header("Pragma: no-cache"); // HTTP 1.0.
header("Expires: 0"); // Proxies.

session_start();

// Eliminar todas las variables de sesión
$_SESSION = array();
session_unset(); // Elimina todas las variables de sesión
session_destroy();
$pdo = null;
// Redirigir a la página de login
header("Location: login");
exit();
