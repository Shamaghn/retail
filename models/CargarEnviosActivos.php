<?php
require_once 'config/db.php';

$CodigoVendedor = $c;

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if ($p == "Administrador") {
    $query = "SELECT * FROM envios WHERE Estado = 1";
    $stmt = $pdo->query($query);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $query = "SELECT * FROM envios WHERE Estado =  1
AND CodigoRetail  =  :CodigoVendedor";
    $stmt = $pdo->prepare($query); // Preparamos la consulta
    $stmt->bindParam(':CodigoVendedor', $CodigoVendedor, PDO::PARAM_STR); // Enlazamos el valor del contrato
    $stmt->execute(); // Ejecutamos la consulta
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC); // Obtenemos los resultados
}