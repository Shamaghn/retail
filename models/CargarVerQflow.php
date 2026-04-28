<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $VerQflow = $_POST["VerQflow"];




    try {
        require_once "config/db.php";

        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $query = "SELECT * FROM QflowFraudes
        WHERE QFlow = $VerQflow ";
        $stmt = $pdo->query($query);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // Manejar cualquier excepción durante la conexión o consulta
        echo "Error: " . $e->getMessage();
    }



    $query2 = "SELECT S.QFlow, S.Identidad, S.Comentario, S.Contrato, S.FechaRegistroComentatio FROM Seguimientos S
    INNER JOIN  QflowFraudes F ON S.QFlow = F.QFlow
    WHERE  S.Qflow = $VerQflow
    ORDER BY S.FechaRegistroComentatio DESC ";
    $stmt2 = $pdo->query($query2);
    $results2 = $stmt2->fetchAll(PDO::FETCH_ASSOC);



    $pdo = null;  // Cerrar la conexión

}
