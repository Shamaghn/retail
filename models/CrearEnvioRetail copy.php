<?php
include_once "config/db.php";

$alerta = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $CodRetail = $_POST["CodRetail"];
    $random = $_POST["random"];
    $TotalLibras = $_POST["TotalLibras"];


    $Rlbsenviado = $_POST["Rlbsenviado"];

    $MontoLbs2 = $_POST["MontoLbs2"];


    $TotalMonto = $_POST["Pr"];
    $descripcionProducto = $_POST["descripcionProducto"];



    $DeptpDestino = $_POST["DeptpDestino"];
    $MunicipioDestino = $_POST["MunicipioDestino"];
    $IdentidadEnvia = $_POST["IdentidadEnvia"];
    $NombreEnvia = $_POST["NombreEnvia"];

    $CelularEnvia = $_POST["CelularEnvia"];


    $IdentidadRecibe = $_POST["IdentidadRecibe"];
    $NombreRecibe = $_POST["NombreRecibe"];
    $CelularRecibe = $_POST["CelularRecibe"];
    $DireccionDestino = $_POST["DireccionDestino"];
    $OperadorLogistico = $_POST["Operador"];
    $MetodoPago = $_POST["MetodoPago"];
    $Banco = $_POST["Banco"];
    $TipoCliente = $_POST["TipoCliente"];
    $Estado = "1";




    try {
        $valorColumna1 = $CodRetail;
        $valorColumna2 = $random;
        $valorColumna3 = $TotalLibras;
        $valorColumna4 = $Rlbsenviado;
        $valorColumna5 = $MontoLbs2;
        $valorColumna6 = $TotalMonto;
        $valorColumna8 = $descripcionProducto;
        $valorColumna9 = $DeptpDestino;
        $valorColumna10 = $MunicipioDestino;



        $valorColumna11 = $IdentidadEnvia;
        $valorColumna12 = $NombreEnvia;
        $valorColumna13 = $CelularEnvia;


        $valorColumna14 = $IdentidadRecibe;
        $valorColumna15 = $NombreRecibe;
        $valorColumna16 = $CelularRecibe;

        $valorColumna17 = $DireccionDestino;

        $valorColumna18  = $Estado;
        
        
        $valorColumna19  = $OperadorLogistico;
        $valorColumna20  = $MetodoPago;
        $valorColumna21  = $Banco;
            $valorColumna22  = $TipoCliente;


            


        $query = "INSERT INTO envios (CodigoRetail, NueroGuia, TotalLibras, RangoPeso, MontoLbs, TotalMonto,DescripcionProducto,DepartamentoEnvio, MunicipioDestino,
        IdentidadEnvia, NombreEnvia, CelularEnvia, IndeitdadRecibe, NombreRecibe, CelularRecibe, DireccionDestino,  Estado, OperadorLogistico,  MetodoPago,  Banco, TipoCliente ) 
        VALUES (:columna1, :columna2, :columna3, :columna4, :columna5, :columna6,  :columna8, :columna9, :columna10, 
        :columna11, :columna12, :columna13, :columna14, :columna15, :columna16, :columna17, :columna18, :columna19, :columna20, :columna21, :columna22)";

        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':columna1', $valorColumna1);
        $stmt->bindParam(':columna2', $valorColumna2);
        $stmt->bindParam(':columna3', $valorColumna3);

        $stmt->bindParam(':columna4', $valorColumna4);
        $stmt->bindParam(':columna5', $valorColumna5);
        $stmt->bindParam(':columna6', $valorColumna6);



        $stmt->bindParam(':columna8', $valorColumna8);
        $stmt->bindParam(':columna9', $valorColumna9);
        $stmt->bindParam(':columna10', $valorColumna10);
        $stmt->bindParam(':columna11', $valorColumna11);

        $stmt->bindParam(':columna12', $valorColumna12);
        $stmt->bindParam(':columna13', $valorColumna13);
        $stmt->bindParam(':columna14', $valorColumna14);
        $stmt->bindParam(':columna15', $valorColumna15);
        $stmt->bindParam(':columna16', $valorColumna16);

        $stmt->bindParam(':columna17', $valorColumna17);
        $stmt->bindParam(':columna18', $valorColumna18);
        $stmt->bindParam(':columna19', $valorColumna19);
        $stmt->bindParam(':columna20', $valorColumna20);
        $stmt->bindParam(':columna21', $valorColumna21);
          $stmt->bindParam(':columna22', $valorColumna22);
        $stmt->execute();



        if ($stmt->rowCount() > 0) {
            $alerta = "<script>Swal.fire({
                title: 'Registro Exitoso!',
                text: 'Se registró envio correctamente',
                icon: 'success'
            }).then(() => {
                window.location.href = '$_SERVER[HTTP_REFERER]';
            })</script>";
        } else {
            $alerta = "<script>Swal.fire({
                title: 'Error!',
                text: 'Ocurrió un problema al guardar los datos. Por favor, vuelve a intentarlo.',
                icon: 'error'
            }).then(() => {
                window.location.href = '$_SERVER[HTTP_REFERER]';
            })</script>";
        }
    } catch (PDOException $e) {
        $alerta = "<script>Swal.fire({
            title: 'Error!',
            text: 'Ocurrió un error en el servidor: " . htmlspecialchars($e->getMessage()) . "',
            icon: 'error'
        })</script>";
    }
    $pdo = null;
} else {
    $alerta = "<script>Swal.fire({
        title: 'Acceso no permitido!',
        text: 'Esta acción no está permitida.',
        icon: 'warning'
    })</script>";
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