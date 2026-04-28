<?php
require_once  'config/db.php';
// Incluye el archivo de conexión

// Asegúrate de que la conexión se estableció correctamente
if (!isset($pdo) || $pdo === null) {
    die("Error: No se pudo establecer la conexión a la base de datos.");
} 

// Configurar el modo de errores de PDO
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Definir consulta
$query2 = "SELECT * FROM Promociones";
$stmt2 = $pdo->query($query2);
$results2 = $stmt2->fetchAll(PDO::FETCH_ASSOC);

?>

