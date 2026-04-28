<?php
include_once "config/db.php";

$alerta = '';
$results = [];
$results2 = [];

try {
    // Obtener todas las promociones al cargar la página
    $query2 = "SELECT a.contador, a.CodigoVendedor, a.Techo, STR_TO_DATE(a.MesActivacion, '%Y-%m-%d')
 as fecha,   b.Nombre FROM Techos a
LEFT JOIN Users b ON a.CodigoVendedor = b.CodigoVendedor
ORDER BY fecha DESC  ";
    $stmt2 = $pdo->query($query2);
    $results2 = $stmt2->fetchAll(PDO::FETCH_ASSOC);

   
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

// Cerrar la conexión
$pdo = null;
?>
