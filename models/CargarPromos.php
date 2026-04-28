<?php
try {




    
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);



 $query2 = "SELECT * FROM Promociones WHERE Estado = 1;";
    $stmt2 = $pdo->prepare($query2);
    $stmt2->execute();
    $results2 = $stmt2->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Manejar cualquier excepción durante la conexión o consulta
    echo "Error: " . $e->getMessage();
}
$pdo = null;  // Cerrar la conexión
