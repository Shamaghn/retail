<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $SUBSCRIBER_ID = $_POST["SUBSCRIBER_ID"];




    try {
        require_once "config/db.php";

        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $query = "SELECT  SUBSCRIBER_ID, TIPO_CLIENTE, NOMBRE_CLIENTE, TIPO_TECNOLOGIA, EJECUTIVO_VENTA, PLAN_COMERCIAL, ESTADO_SERVICIO, COUNT(CONTRATO) AS CANTIDAD FROM AltasArchivo
        WHERE SUBSCRIBER_ID = $SUBSCRIBER_ID
       AND TRIM(PRODUCTO_ID) NOT IN ( SELECT TRIM(IdProducto) FROM RegistroCajaArchivo)       
        GROUP BY SUBSCRIBER_ID, TIPO_CLIENTE, NOMBRE_CLIENTE, TIPO_TECNOLOGIA, EJECUTIVO_VENTA, PLAN_COMERCIAL, ESTADO_SERVICIO ";
        $stmt = $pdo->query($query);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // Manejar cualquier excepción durante la conexión o consulta
        echo "Error: " . $e->getMessage();
    }



    $query2 = "SELECT DISTINCT CONTRATO, PRODUCTO_ID, SUBSCRIBER_ID, NOMBRE_CLIENTE, NOMBRE_EMPLEADO FROM AltasArchivo 
    WHERE  SUBSCRIBER_ID = $SUBSCRIBER_ID
    AND PRODUCTO_ID NOT IN (SELECT IdProducto FROM RegistroCajaArchivo)";
    $stmt2 = $pdo->query($query2);
    $results2 = $stmt2->fetchAll(PDO::FETCH_ASSOC);



    $query4 = "SELECT DISTINCT CONTRATO FROM AltasArchivo 
    WHERE  SUBSCRIBER_ID = $SUBSCRIBER_ID ";
    $stmt4 = $pdo->query($query4);
    $results4 = $stmt4->fetchAll(PDO::FETCH_ASSOC);



    $query6 = "SELECT DISTINCT CONTRATO, PRODUCTO_ID, SUBSCRIBER_ID, NOMBRE_CLIENTE, NOMBRE_EMPLEADO FROM AltasArchivo 
    WHERE  SUBSCRIBER_ID = $SUBSCRIBER_ID";
    $stmt6 = $pdo->query($query6);
    $results6 = $stmt6->fetchAll(PDO::FETCH_ASSOC);








    $pdo = null;  // Cerrar la conexión

}
