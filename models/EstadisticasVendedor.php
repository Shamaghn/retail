<?php
include_once "config/db.php";

$results = [];
$results2 = [];
$results3 = [];

try {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // === 1. TECHO MÁS RECIENTE POR VENDEDOR ===
    $query = "SELECT a.CodigoVendedor,  CONCAT('Lps.', FORMAT(a.Techo, 2)) as tech
              FROM Techos a
              WHERE a.CodigoVendedor = :codigo
              ORDER BY STR_TO_DATE(MesActivacion, '%Y-%m-%d') DESC
              LIMIT 1;";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':codigo', $c, PDO::PARAM_STR);
    $stmt->execute();
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // === 2. CLIENTES NUEVOS ===
    $query2 = "SELECT a.CodigoRetail, COUNT(*) as cod
               FROM envios a
               WHERE a.Estado = 1
                 AND TRIM(a.CodigoRetail) = TRIM(:codigo)
                 AND TipoCliente = 'Cliente nuevo'
               GROUP BY a.CodigoRetail;";
    $stmt2 = $pdo->prepare($query2);
    $stmt2->bindParam(':codigo', $c, PDO::PARAM_STR);
    $stmt2->execute();
    $results2 = $stmt2->fetchAll(PDO::FETCH_ASSOC);

    // === 3. CLIENTES RECURRENTES ===
    $query3 = "SELECT a.CodigoRetail, COUNT(*) as codigo
               FROM envios a
               WHERE a.Estado = 1
                 AND a.CodigoRetail = :codigo
                 AND TipoCliente = 'Cliente existente'
               GROUP BY a.CodigoRetail;";
    $stmt3 = $pdo->prepare($query3);
    $stmt3->bindParam(':codigo', $c, PDO::PARAM_STR);
    $stmt3->execute();
    $results3 = $stmt3->fetchAll(PDO::FETCH_ASSOC);



     // === 4.monto vendido ===
    $query4 = "SELECT
a.CodigoRetail AS COD,
CONCAT('Lps.', FORMAT(SUM(a.TotalMonto), 2)) AS tmonto
FROM envios a
  where 
   MONTH(CURDATE()) = MONTH(STR_TO_DATE(a.FechaRegistro, '%Y-%m-%d')) 
    AND YEAR(CURDATE()) =  YEAR(STR_TO_DATE(a.FechaRegistro, '%Y-%m-%d')) 
    AND a.CodigoRetail = :codigo
  group by 
  COD;";
    $stmt4 = $pdo->prepare($query4);
    $stmt4->bindParam(':codigo', $c, PDO::PARAM_STR);
    $stmt4->execute();
    $results4 = $stmt4->fetchAll(PDO::FETCH_ASSOC);






  // === 5.Metodos de pago ===
    $query5 = "SELECT
a.MetodoPago as mpago,
CONCAT('Lps.', FORMAT(SUM(a.TotalMonto), 2)) AS tmonto
FROM envios a
  where 
   MONTH(CURDATE()) = MONTH(STR_TO_DATE(a.FechaRegistro, '%Y-%m-%d')) 
    AND YEAR(CURDATE()) =  YEAR(STR_TO_DATE(a.FechaRegistro, '%Y-%m-%d')) 
        AND a.CodigoRetail = :codigo
  group by 
  mpago;";
    $stmt5 = $pdo->prepare($query5);
    $stmt5->bindParam(':codigo', $c, PDO::PARAM_STR);
    $stmt5->execute();
    $results5 = $stmt5->fetchAll(PDO::FETCH_ASSOC);




    

  // === 6.Recaudo por banco ===
    $query6 = "SELECT
a.Banco as Ba,
CONCAT('Lps.', FORMAT(SUM(a.TotalMonto), 2)) AS tmonto
FROM envios a
  where 
   MONTH(CURDATE()) = MONTH(STR_TO_DATE(a.FechaRegistro, '%Y-%m-%d')) 
    AND YEAR(CURDATE()) =  YEAR(STR_TO_DATE(a.FechaRegistro, '%Y-%m-%d')) 
        AND a.CodigoRetail = :codigo
  group by 
  Ba;";
    $stmt6 = $pdo->prepare($query6);
    $stmt6->bindParam(':codigo', $c, PDO::PARAM_STR);
    $stmt6->execute();
    $results6 = $stmt6->fetchAll(PDO::FETCH_ASSOC);





    
  // === 7.% vendido vs techo ===
    $query7 = "SELECT
FORMAT((SUM(a.TotalMonto) / b.Techo) * 100, 0) as mon
FROM envios a
INNER JOIN Techos b ON a.CodigoRetail = b.CodigoVendedor
  where 
   MONTH(CURDATE()) = MONTH(STR_TO_DATE(a.FechaRegistro, '%Y-%m-%d')) 
    AND YEAR(CURDATE()) =  YEAR(STR_TO_DATE(a.FechaRegistro, '%Y-%m-%d'))
    AND a.CodigoRetail = :codigo ;";
    $stmt7 = $pdo->prepare($query7);
    $stmt7->bindParam(':codigo', $c, PDO::PARAM_STR);
    $stmt7->execute();
    $results7 = $stmt7->fetchAll(PDO::FETCH_ASSOC);




    // === 8.% vendido vs techo ===
    $query8 = "SELECT
CONCAT('Lps.', FORMAT(b.Techo, 2)) as t,
CONCAT('Lps.', FORMAT(SUM(a.TotalMonto), 2)) as m
FROM envios a
INNER JOIN Techos b ON a.CodigoRetail = b.CodigoVendedor
  where 
   MONTH(CURDATE()) = MONTH(STR_TO_DATE(a.FechaRegistro, '%Y-%m-%d')) 
    AND YEAR(CURDATE()) =  YEAR(STR_TO_DATE(a.FechaRegistro, '%Y-%m-%d')) 
     AND a.CodigoRetail = :codigo
    group by t;";
    $stmt8 = $pdo->prepare($query8);
    $stmt8->bindParam(':codigo', $c, PDO::PARAM_STR);
    $stmt8->execute();
    $results8 = $stmt8->fetchAll(PDO::FETCH_ASSOC);


    
    // === 9.% Comisiones ===
    $query9 = "SELECT a.TipoCliente,  
CASE
WHEN a.TipoCliente = 'Cliente existente' THEN CONCAT('L.', FORMAT(COUNT(a.TipoCliente) * 50, 2))
WHEN  a.TipoCliente = 'Cliente nuevo' THEN CONCAT('L.', FORMAT(COUNT(a.TipoCliente) * 100, 2))
ELSE
'--'
END as comision ,
COUNT(a.TipoCliente) cant FROM envios a
WHERE a.CodigoRetail = :codigo
group by a.TipoCliente;";
    $stmt9 = $pdo->prepare($query9);
    $stmt9->bindParam(':codigo', $c, PDO::PARAM_STR);
    $stmt9->execute();
    $results9 = $stmt9->fetchAll(PDO::FETCH_ASSOC);




        
    // === 9.% Comisiones ===
    $query10 = "SELECT 
   CONCAT('Lps.', FORMAT(SUM(
        CASE
            WHEN a.TipoCliente = 'Cliente existente' THEN 50
            WHEN a.TipoCliente = 'Cliente nuevo' THEN 100
            ELSE 0
        END
    ), 2)) AS comision_total,
    COUNT(*) AS cant_total
FROM envios a
WHERE a.CodigoRetail = :codigo;";
    $stmt10 = $pdo->prepare($query10);
    $stmt10->bindParam(':codigo', $c, PDO::PARAM_STR);
    $stmt10->execute();
    $results10 = $stmt10->fetchAll(PDO::FETCH_ASSOC);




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
?>
