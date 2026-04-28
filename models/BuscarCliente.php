<?php 
include_once '../config/db.php';

$identidad = $_POST['IdentidadEnvia'] ?? '';

$sql = "SELECT COUNT(*) AS total FROM Clientes WHERE Identidad = :identidad";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':identidad', $identidad, PDO::PARAM_STR);
$stmt->execute();
$result = $stmt->fetch();

$respuesta = ($result['total'] > 0) ? 'Cliente existente' : 'Cliente nuevo';

echo $respuesta;

// Cerrar conexión (opcional con PDO)
$pdo = null;
?>
