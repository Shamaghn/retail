<?php
try {
    require_once "config/db.php";



    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);



    $query = "SELECT * FROM QflowFraudes
    WHERE  Estado in ('Revision de documentacion', 'Espera justificación tienda', 'Espera justificación dist', 'Validacion de campo', 'Solicitud Archivo', 'No corresponde')
    AND MOTIVO IN ('Seguimiento', '') 
    AND TRIM(Usuario) = TRIM('" . $n . "')
    ";

    $stmt = $pdo->query($query);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Manejar cualquier excepción durante la conexión o consulta
    echo "Error: " . $e->getMessage();
}
$pdo = null;  // Cerrar la conexión