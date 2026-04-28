<?php
include_once "config/db.php";

$alerta = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Recoger datos del formulario
    $CodRetail = $_POST["CodRetail"];
    $random = $_POST["random"];
    $TotalLibras = $_POST["TotalLibras"];
 
    $MontoLbs2 = $_POST["MontoLbs2"];
    $TotalMonto = $_POST["Pr"];
    $descripcionProducto = $_POST["descripcionProducto"];
 
    $MunicipioDestino = $_POST["MunicipioDestino"];
    $IdentidadEnvia = $_POST["IdentidadEnvia"];
    $NombreEnvia = $_POST["NombreEnvia"];
    $CelularEnvia = $_POST["CelularEnvia"];
    $IdentidadRecibe = $_POST["IdentidadRecibe"];
    $NombreRecibe = $_POST["NombreRecibe"];
    $CelularRecibe = $_POST["CelularRecibe"];
    $DireccionDestino = $_POST["DireccionDestino"];
    
    
    
    $Tipificacion = $_POST["Tipificacion"];
    $porcen = $_POST["porcen"];
    $descuentoTotal = $_POST["descuentoTotal"];
    $Seguimiento = $_POST["Seguimiento"];
        $Tipificacion2 = $_POST["Tipificacion2"];
    $Estado = "1";

    try {
        // Consulta SQL corregida
        $query = "UPDATE envios 
                  SET NombrePromocion = :Tipificacion,
                      PorcenPromocion = :porcen,
                      SaldoConDespuesto = :descuentoTotal
                  WHERE NueroGuia = :guia";

        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':Tipificacion', $Tipificacion);
        $stmt->bindParam(':porcen', $porcen);
        $stmt->bindParam(':descuentoTotal', $descuentoTotal);
        $stmt->bindParam(':guia', $random);

        $stmt->execute();






          $query2 = "INSERT INTO seguimiento (CodigoRetail,  guia, seguimiento, status) 
            VALUES (:columna1, :columna2, :columna3, :columna4)";

            $stmt2 = $pdo->prepare($query2);
            $stmt2->bindParam(':columna1', $CodRetail);
            $stmt2->bindParam(':columna2', $random);
            $stmt2->bindParam(':columna3', $Seguimiento);
            $stmt2->bindParam(':columna4', $Tipificacion2);
            $stmt2->execute();




        if ($stmt->rowCount() > 0) {
            $alerta = "<script>Swal.fire({
                title: 'Registro Exitoso!',
                text: 'Se registró envio correctamente',
                icon: 'success'
            }).then(() => {
                window.location.href = 'BuscarEnviosActivos';
            })</script>";
        } else {
            $alerta = "<script>Swal.fire({
                title: 'Sin cambios',
                text: 'No se modificaron registros.',
                icon: 'info'
            }).then(() => {
                window.location.href = 'BuscarEnviosActivos';
            })</script>";
        }
    } catch (PDOException $e) {
        $alerta = "<script>Swal.fire({
            title: 'Error!',
            text: 'Ocurrió un error en el servidor: " . htmlspecialchars($e->getMessage()) . "',
            icon: 'error'
        })</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registro</title>
    <script src="part/sweetalert2@11.js"></script>
</head>
<body>
    <?php echo $alerta; ?>
</body>
</html>
