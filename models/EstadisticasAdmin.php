<?php
include_once "config/db.php";

$results = [];
$results2 = [];
$results3 = [];

try {
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  // === 1. TOP VENTAS MONTO MAS ALTO ===
  $query = "SELECT a.CodigoRetail, b.Nombre, SUM(a.TotalMonto) as Tol 
    FROM envios a 
    INNER JOIN Users b ON a.CodigoRetail = b.CodigoVendedor
    WHERE MONTH(CURDATE()) = MONTH(STR_TO_DATE(a.FechaRegistro, '%Y-%m-%d')) 
      AND YEAR(CURDATE()) = YEAR(STR_TO_DATE(a.FechaRegistro, '%Y-%m-%d')) 
    GROUP BY a.CodigoRetail, b.Nombre
    ORDER BY Tol DESC
";
  $stmt = $pdo->prepare($query);
  $stmt->execute();
  $results = $stmt->fetchAll(PDO::FETCH_ASSOC);



  // === 2. TECHO MÁS RECIENTE POR VENDEDOR ===
  $query2 = "SELECT CONCAT('Lps. ', FORMAT((SUM(c.Techo)), 2))  as Tolt, FORMAT((SUM(a.TotalLibras)), 2) LB, CONCAT('Lps. ', FORMAT((SUM(a.TotalMonto)), 2)) as Tol 
FROM envios a 
INNER JOIN Users b ON a.CodigoRetail = b.CodigoVendedor
LEFT JOIN Techos c ON a.CodigoRetail = c.CodigoVendedor
WHERE MONTH(CURDATE()) = MONTH(STR_TO_DATE(a.FechaRegistro, '%Y-%m-%d')) 
  AND YEAR(CURDATE()) = YEAR(STR_TO_DATE(a.FechaRegistro, '%Y-%m-%d')) ";
  $stmt2 = $pdo->prepare($query2);
  $stmt2->execute();
  $results2 = $stmt2->fetchAll(PDO::FETCH_ASSOC);



  // === 3. Tipo de cliente ===
  $query3 = "SELECT 
    a.TipoCliente AS Cc, 
    COUNT(a.TipoCliente) AS Cantidad, 
    CONCAT('Lps.', FORMAT(SUM(a.TotalMonto), 2)) AS TotalM 
FROM envios a
WHERE 
    MONTH(CURDATE()) = MONTH(STR_TO_DATE(a.FechaRegistro, '%Y-%m-%d')) 
    AND YEAR(CURDATE()) = YEAR(STR_TO_DATE(a.FechaRegistro, '%Y-%m-%d')) 
GROUP BY a.TipoCliente;";
  $stmt3 = $pdo->prepare($query3);
  $stmt3->execute();
  $results3 = $stmt3->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
  echo "Error al ejecutar consultas: " . $e->getMessage();
}

// Cerrar conexión
$pdo = null;

// Si deseas, aquí puedes devolver los resultados como JSON para integrarlos al dashboard
/*
echo json_encode([
    'techo' => $results,
    'clientes_nuevos' => $results2,
    'clientes_recurrentes' => $results3
]);
*/