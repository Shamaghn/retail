<?php

include_once 'config/db.php';

$usuario = 'Admin';
$nueva_contrasena = trim('1234');
$hash = password_hash($nueva_contrasena, PASSWORD_DEFAULT); // Generar nuevo hash
$query = "UPDATE Users SET contrasena = :hash WHERE Usuario = :usuario";
$stmt = $pdo->prepare($query);
$stmt->bindParam(':hash', $hash, PDO::PARAM_STR);
$stmt->bindParam(':usuario', $usuario, PDO::PARAM_STR);
if ($stmt->execute()) {
    echo "Contraseña actualizada con éxito.";
} else {
    echo "Error al actualizar la contraseña.";
}