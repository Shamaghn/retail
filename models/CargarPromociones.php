<?php
include_once "config/db.php";

$alerta = '';
$results = [];
$results2 = [];

try {
    // Obtener todas las promociones al cargar la página
    $query2 = "SELECT * FROM Promociones";
    $stmt2 = $pdo->query($query2);
    $results2 = $stmt2->fetchAll(PDO::FETCH_ASSOC);

    // Si se envió el formulario
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $id = $_POST["id"];

        $query = "SELECT * FROM Promociones WHERE contador = :id";
        $stmt = $pdo->prepare($query);
        $stmt->execute(['id' => $id]);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

// Cerrar la conexión
$pdo = null;
?>
