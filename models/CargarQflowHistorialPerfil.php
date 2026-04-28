<?php
require_once 'config/db.php'; // Asegúrate de que la ruta sea correcta

// Ahora $pdo debería estar disponible
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$query2 = "SELECT * FROM QflowFraudes";
$stmt2 = $pdo->query($query2);
$results2 = $stmt2->fetchAll(PDO::FETCH_ASSOC);
