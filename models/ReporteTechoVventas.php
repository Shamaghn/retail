<?php
include_once "config/db.php";

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $FechaI = $_POST["FechaI"];
    $FechaF = $_POST["FechaF"];


    $query = "INSERT INTO ReporteGeneradosLog (FechaInicio, FechaFinal) 
            VALUES (:columna1, :columna2)";

            $stmt = $pdo->prepare($query);
            $stmt->bindParam(':columna1', $FechaI);
            $stmt->bindParam(':columna2', $FechaF);
            $stmt->execute();

    try {
        // Cabeceras para Excel
        header("Content-Type: application/vnd.ms-excel; charset=utf-8");
        header("Content-Disposition: attachment; filename=Ventas_vs_Techo.xls");
        header("Pragma: no-cache");
        header("Expires: 0");

        echo "<table border='1'>";
        echo "<tr>
                <th>Codigo Vendedor</th>
                <th>Nombre Vendedor</th>
                <th>Techo</th>
                <th>Total Monto (Lps.)</th>
                <th>%</th>
                <th>Clientes nuevos</th>
                <th>Clientes Existentes</th>
                <th>Clientes Comision</th>
              </tr>";

        $query13 = "SELECT 
    a.CodigoRetail AS k, 
    c.Nombre AS m, 
    CONCAT('Lps.', FORMAT(b.Techo, 2)) AS t,
    -- Total monto formateado
    CONCAT('Lps.', FORMAT(SUM(a.TotalMonto), 2)) AS a,
    -- Porcentaje sobre techo
    CONCAT(FORMAT((SUM(a.TotalMonto)/b.Techo) * 100, 2), '%') AS Porcen,
      -- Total clientes nuevos
    SUM(CASE WHEN a.TipoCliente = 'Cliente nuevo' THEN 1 ELSE 0 END) AS clientesnuevos,
    -- Total clientes existentes
    SUM(CASE WHEN a.TipoCliente = 'Cliente existente' THEN 1 ELSE 0 END) AS clientesexistentes,
    -- Comisión: 100 por cliente nuevo, 50 por existente
    (SUM(CASE WHEN a.TipoCliente = 'Cliente nuevo' THEN 1 ELSE 0 END) * 100 +
     SUM(CASE WHEN a.TipoCliente = 'Cliente existente' THEN 1 ELSE 0 END) * 50) AS comision
FROM envios a
LEFT JOIN Techos b ON a.CodigoRetail = b.CodigoVendedor
LEFT JOIN Users c ON a.CodigoRetail = c.CodigoVendedor
WHERE a.FechaRegistro BETWEEN :FechaI AND :FechaF
AND MONTH(MesActivacion) = MONTH(:mes)
GROUP BY a.CodigoRetail, c.Nombre, b.Techo;";
        $stmt13 = $pdo->prepare($query13);
        $stmt13->bindParam(":FechaI", $FechaI);
        $stmt13->bindParam(":FechaF", $FechaF);
          $stmt13->bindParam(":mes", $FechaI);
        $stmt13->execute();
        $results13 = $stmt13->fetchAll(PDO::FETCH_ASSOC);

       foreach ($results13 as $row) {
            echo "<tr>
                    <td>{$row['k']}</td>
                    <td>{$row['m']}</td> 
                    <td>{$row['t']}</td>
                    <td>{$row['a']}</td>
                    <td>{$row['Porcen']}</td>
                  
                    <td>{$row['clientesnuevos']}</td>
                    <td>{$row['clientesexistentes']}</td>
                    <td>{$row['comision']}</td>
                  </tr>";
        }

        echo "</table>";

        // Redirige a otra página

      
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}

?>
