<?php
try {
    require_once "config/db.php";

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $query = "SELECT C.Contrato, C.IdCliente, C.Nombre, A.Total,  B.Comentario, B.FechaGestion
FROM AltasAlarmas A
INNER JOIN (
    SELECT B.Contrato, B.Comentario, B.FechaGestion
    FROM Gestiones B
    INNER JOIN (
        SELECT Contrato, MAX(FechaGestion) AS MaxFechaGestion
        FROM Gestiones
        WHERE Categoria IN ('NO CONTESTO', 'APAGADO', 'PIDE DEVOLVER LLAMADA')
        GROUP BY Contrato
        HAVING COUNT(Contrato) = 1 -- Solo incluir contratos con una única ocurrencia
    ) B2 ON B.Contrato = B2.Contrato AND B.FechaGestion = B2.MaxFechaGestion
    WHERE B.Categoria IN ('NO CONTESTO', 'APAGADO', 'PIDE DEVOLVER LLAMADA')
) B ON A.Contrato = B.Contrato
INNER JOIN AltasActuales C ON A.Contrato = C.Contrato
WHERE B.Contrato NOT IN (
    SELECT Contrato
    FROM Gestiones
    GROUP BY Contrato
    HAVING COUNT(Contrato) > 1
);";
    $stmt = $pdo->query($query);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Manejar cualquier excepción durante la conexión o consulta
    echo "Error: " . $e->getMessage();
}
$pdo = null;  // Cerrar la conexión