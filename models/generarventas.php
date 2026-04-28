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
        header("Content-Disposition: attachment; filename=reporte_envios.xls");
        header("Pragma: no-cache");
        header("Expires: 0");

        echo "<table border='1'>";
        echo "<tr>
                <th>Codigo Retail</th>
                <th>Numero Guia</th>
                <th>Operador Logistico</th>
                <th>Metodo de Pago</th>
                <th>Total Monto</th>
                <th>Fecha Registro</th>
              </tr>";

        $query13 = "SELECT * FROM envios WHERE FechaRegistro BETWEEN :FechaI AND :FechaF";
        $stmt13 = $pdo->prepare($query13);
        $stmt13->bindParam(":FechaI", $FechaI);
        $stmt13->bindParam(":FechaF", $FechaF);
        $stmt13->execute();
        $results13 = $stmt13->fetchAll(PDO::FETCH_ASSOC);

        foreach ($results13 as $row) {
            echo "<tr>
                    <td>{$row['CodigoRetail']}</td>
                    <td>{$row['NueroGuia']}</td>
                    <td>{$row['OperadorLogistico']}</td>
                    <td>{$row['MetodoPago']}</td>
                    <td>{$row['TotalMonto']}</td>
                    <td>{$row['FechaRegistro']}</td>
                  </tr>";
        }

        echo "</table>";

        // Redirige a otra página

      
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}

?>
