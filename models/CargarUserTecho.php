<?php

include_once "config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['CrearTecho'])) {
    try {
        // Recupera y sanitiza el valor del contador
        $id = htmlspecialchars($_POST['CrearTecho']);

        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Consulta preparada para evitar inyecciones SQL
        $query = "SELECT * FROM Users WHERE CodigoVendedor = :contador";
        $stmt = $pdo->prepare($query); // Preparamos la consulta
        $stmt->bindParam(':contador', $id, PDO::PARAM_STR); // Enlazamos el valor de contador
        $stmt->execute(); // Ejecutamos la consulta
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC); // Obtenemos los resultados

        // Opcional: mostrar resultados para depuración
        // print_r($results);

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
