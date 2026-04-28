<?php
require_once 'config/db.php';

$CodigoVendedor = $c;

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if ($p == "Administrador") {
    $query = "SELECT contador as id, FechaInicio, FechaFinal, FechaGeneracion FROM ReporteGeneradosLog
order by id Desc";
    $stmt = $pdo->query($query);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
   $query = "SELECT contador as id, FechaInicio, FechaFinal, FechaGeneracion FROM ReporteGeneradosLog
order by id Desc";
    $stmt = $pdo->query($query);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
}