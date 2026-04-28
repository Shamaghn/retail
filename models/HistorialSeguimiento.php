<?php

include_once "config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $NueroGuia2 = $_POST["seguimiento"];

    try {
        // Recupera y sanitiza el valor del contrato
        $NueroGuia2 = htmlspecialchars($_POST['seguimiento']);



        // Usamos una consulta preparada para evitar inyecciones SQL
        $query2 = "SET lc_time_names = 'es_ES';
SELECT MONTHNAME(fecha) AS mes_texto, CodigoRetail, guia, DAY(fecha) AS Fech,   seguimiento, status, fecha  FROM seguimiento 
WHERE guia = :NueroGuia ";
        $stmt2 = $pdo->prepare($query2); // Preparamos la consulta
        $stmt2->bindParam(':NueroGuia', $NueroGuia2, PDO::PARAM_STR); // Enlazamos el valor del contrato
        $stmt2->execute(); // Ejecutamos la consulta
        $results2 = $stmt2->fetchAll(PDO::FETCH_ASSOC); // Obtenemos los resultados
    } catch (PDOException $e) {
        // Manejar cualquier excepción durante la conexión o consulta
        echo "Error: " . $e->getMessage();
    }
}

$pdo = null; // Cerramos la conexión