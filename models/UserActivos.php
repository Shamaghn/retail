<?php


try {
    // Verificar si la sesión del usuario está activa
    if (!isset($_SESSION['Usuario'])) {
        die("Error: No se ha iniciado sesión.");
    }

    require_once "config/db.php";
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $co = $_SESSION['Usuario']; // Obtener el nombre de usuario de la sesión

    // Consulta usando prepared statements para evitar SQL injection
    $query = "SELECT A.Usuario AS N, A.Perfil AS P, CodigoVendedor As C, CodigoMaestro  AS M
              FROM Users A
              WHERE A.Usuario = :usuario";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':usuario', $co, PDO::PARAM_STR);
    $stmt->execute();

    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($results) > 0) {
        // Asignar los valores de la consulta a las variables
        foreach ($results as $row) {
            $n = $row['N'];  // Nombre de usuario
            $p = $row['P'];  // Perfil del usuario
            $c = $row['C'];  // Perfil del usuario
            $m = $row['M'];  // Codigo maestro
        }
    } else {
        echo "No se encontraron resultados para este usuario.";
    }
} catch (PDOException $e) {
    // Manejar cualquier excepción durante la conexión o consulta
    echo "Error: " . $e->getMessage();
}

// Obtener la dirección IP del cliente
$ip_cliente = $_SERVER['REMOTE_ADDR'];