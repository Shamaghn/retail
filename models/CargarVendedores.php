<?php
include_once "config/db.php";

$alerta = '';
$results = [];


try {
    // Obtener todas las promociones al cargar la página
    $query = "SELECT * FROM Users WHERE Perfil = 'Retail'";
    $stmt = $pdo->query($query);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

// Cerrar la conexión
$pdo = null;
?>
