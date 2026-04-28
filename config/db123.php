<?php
$host = '50.31.177.117';
$db = 'ywftzdct_sirri';
$user = 'ywftzdct_ongs';
$pass = 'temp%12355';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    echo "Error en la conexión: " . $e->getMessage();
    exit; // Termina la ejecución si hay un error en la conexión
}
