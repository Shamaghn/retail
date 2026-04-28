<?php

include_once "config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $NueroGuia = $_POST["seguimiento"];

    try {
        // Recupera y sanitiza el valor del contrato
        $NueroGuia = htmlspecialchars($_POST['seguimiento']);

        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Usamos una consulta preparada para evitar inyecciones SQL
        $query = "SELECT * FROM envios WHERE NueroGuia = :NueroGuia ";
        $stmt = $pdo->prepare($query); // Preparamos la consulta
        $stmt->bindParam(':NueroGuia', $NueroGuia, PDO::PARAM_STR); // Enlazamos el valor del contrato
        $stmt->execute(); // Ejecutamos la consulta
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC); // Obtenemos los resultados


 $query2 = "SELECT * FROM Promociones WHERE Estado = 1;";
    $stmt2 = $pdo->prepare($query2);
    $stmt2->execute();
    $results2 = $stmt2->fetchAll(PDO::FETCH_ASSOC);





    } catch (PDOException $e) {
        // Manejar cualquier excepción durante la conexión o consulta
        echo "Error: " . $e->getMessage();
    }
}

$pdo = null; // Cerramos la conexión