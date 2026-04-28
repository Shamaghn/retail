<?php
require_once 'config/db.php'; // Asegúrate de que la ruta sea correcta

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Usamos una consulta preparada para evitar inyecciones SQL
$query = "SELECT A.IdCliente, A.contrato, A.Periodo, A.Ccemail, A.Plan,  A.Equipo,  A.Financiamiento, CONCAT('L.',A.PrecioServicio) AS PrecioServicio, A.Nombre,  A.NumeroTelefono, A.Ciclo,A.Direccion, A.Municipio , A.Departamento, B.Categoria, B.Comentario   FROM AltasActuales A
LEFT JOIN (
    SELECT Contrato, Categoria, Comentario, FechaGestion
    FROM Gestiones B
    WHERE B.Categoria IN ('NO CONTESTO', 'APAGADO', 'PIDE DEVOLVER LLAMADA')
      AND B.FechaGestion = (
          SELECT MAX(FechaGestion)
          FROM Gestiones B2
          WHERE B.Contrato = B2.Contrato
            AND B2.Categoria IN ('NO CONTESTO', 'APAGADO', 'PIDE DEVOLVER LLAMADA')
      )
) B ON A.Contrato = B.Contrato 
WHERE A.Contrato = :contrato";
$stmt = $pdo->prepare($query); // Preparamos la consulta
$stmt->bindParam(':contrato', $contrato, PDO::PARAM_STR); // Enlazamos el valor del contrato
$stmt->execute(); // Ejecutamos la consulta
$results = $stmt->fetchAll(PDO::FETCH_ASSOC); // Obtenemos los resultados