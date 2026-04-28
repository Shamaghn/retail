<?php


require_once "config/db.php"; // Conectar con la base de datos

// Función para cerrar sesión de forma segura
function cerrarSesion()
{
    session_unset(); // Eliminar todas las variables de sesión
    session_destroy(); // Destruir la sesión
    header("Location: login");
    exit();
}

// Verificar si la sesión está activa y si los valores esperados están definidos
if (!isset($_SESSION['Usuario']) || !isset($_SESSION['session_id'])) {
    cerrarSesion();
}

try {
    // Asegurar que la conexión PDO está disponible
    if (!isset($pdo)) {
        throw new Exception("Error: Conexión a la base de datos no disponible.");
    }

    // Consultar el session_id de la base de datos para el usuario actual
    $query = "SELECT session_id FROM Users WHERE Usuario = :Usuario";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':Usuario', $_SESSION['Usuario'], PDO::PARAM_STR);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // Verificar si el session_id almacenado en la base de datos coincide con el de la sesión actual
        if ($row['session_id'] !== $_SESSION['session_id']) {
            cerrarSesion();
        }
    } else {
        cerrarSesion(); // Si no se encuentra el usuario, cerrar sesión
    }
} catch (Exception $e) {
    error_log("Error en el control de sesiones: " . $e->getMessage());
    cerrarSesion();
}