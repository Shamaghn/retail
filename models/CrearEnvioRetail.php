<?php
include_once "config/db.php";

$alerta = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // Recibir datos
        $CodRetail       = $_POST["CodRetail2"];
        $random          = $_POST["random"];
        $TotalLibras     = $_POST["TotalLibras"];
        $MontoLbs2       = $_POST["MontoLbs2"];
        $TotalMonto      = $_POST["Pr"];
        $descripcionProd = $_POST["descripcionProducto"];
        $DeptoDestino    = $_POST["DeptpDestino"];
        $Municipio       = $_POST["MunicipioDestino"];
        $IdentidadEnvia  = $_POST["IdentidadEnvia"];
        $NombreEnvia     = $_POST["NombreEnvia"];
        $CelularEnvia    = $_POST["CelularEnvia"];
        $NombreRecibe    = $_POST["NombreRecibe"];
        $CelularRecibe   = $_POST["CelularRecibe"];
        $Direccion       = $_POST["DireccionDestino"];
        $Operador        = $_POST["Operador"];
        $MetodoPago      = $_POST["MetodoPago"];
        $Banco           = $_POST["Banco"];
        $TipoCliente     = $_POST["TipoCliente"];
        $Cliente         = $_POST["Cliente"];
        $Estado          = 1;

        // Guardar Cliente nuevo
        if ($TipoCliente == 'Cliente nuevo') {
            $sqlCliente = "INSERT INTO Clientes (Identidad, NombreCliente, Telefono) 
                           VALUES (:identidad, :nombre, :celular)";
            $stmt = $pdo->prepare($sqlCliente);
            $stmt->execute([
                ':identidad' => $IdentidadEnvia,
                ':nombre'    => $NombreEnvia,
                ':celular'   => $CelularEnvia
            ]);
        }

        // Guardar Envío
        $sqlEnvio = "INSERT INTO envios (
            CodigoRetail, NueroGuia, TotalLibras, MontoLbs, TotalMonto, DescripcionProducto,
            DepartamentoEnvio, MunicipioDestino, IdentidadEnvia, NombreEnvia, CelularEnvia,
            NombreRecibe, CelularRecibe, DireccionDestino, Estado, OperadorLogistico, MetodoPago,
            Banco, TipoCliente, Cliente
        ) VALUES (
            :codRetail, :guia, :totalLibras, :montoLb, :totalMonto, :descProd,
            :depto, :municipio, :identidad, :nombreEnvia, :celularEnvia,
            :nombreRecibe, :celularRecibe, :direccion, :estado, :operador, :metodoPago,
            :banco, :tipoCliente, :cliente
        )";

        $stmt = $pdo->prepare($sqlEnvio);
        $stmt->execute([
            ':codRetail'     => $CodRetail,
            ':guia'          => $random,
            ':totalLibras'   => $TotalLibras,
            ':montoLb'       => $MontoLbs2,
            ':totalMonto'    => $TotalMonto,
            ':descProd'      => $descripcionProd,
            ':depto'         => $DeptoDestino,
            ':municipio'     => $Municipio,
            ':identidad'     => $IdentidadEnvia,
            ':nombreEnvia'   => $NombreEnvia,
            ':celularEnvia'  => $CelularEnvia,
            ':nombreRecibe'  => $NombreRecibe,
            ':celularRecibe' => $CelularRecibe,
            ':direccion'     => $Direccion,
            ':estado'        => $Estado,
            ':operador'      => $Operador,
            ':metodoPago'    => $MetodoPago,
            ':banco'         => $Banco,
            ':tipoCliente'   => $TipoCliente,
            ':cliente'       => $Cliente
        ]);

        $alerta = "<script>Swal.fire({
            title: 'Registro Exitoso!',
            text: 'Se registró envío correctamente',
            icon: 'success'
        }).then(() => { window.location.href = '$_SERVER[HTTP_REFERER]'; });</script>";

    } catch (PDOException $e) {
        $alerta = "<script>Swal.fire({
            title: 'Error!',
            text: 'Ocurrió un error: ".htmlspecialchars($e->getMessage())."',
            icon: 'error'
        });</script>";
    }

    $pdo = null;
} else {
    $alerta = "<script>Swal.fire({
        title: 'Acceso no permitido!',
        text: 'Esta acción no está permitida.',
        icon: 'warning'
    });</script>";
}
?>

<html>
<head>
    <script src="part/sweetalert2@11.js"></script>
</head>
<body>
    <?php echo $alerta; ?>
</body>
</html>
