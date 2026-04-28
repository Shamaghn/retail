<?php
include_once "config/db.php";

$alerta = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Recibir los valores del formulario
    $NombrePromocion = $_POST["NombrePromocion"];
    $PorcentajePromo = $_POST["PorcentajePromo"];
    $Descripcion = $_POST["Descripcion"];
$Estado = 1;

    try {

        $valorColumna1 = $NombrePromocion;
        $valorColumna2 = $PorcentajePromo;
        $valorColumna3 = $Descripcion;
        $valorColumna4 = $Estado;
   





        $query = "INSERT INTO Promociones ( NombrePromocion, ProcentajePromocion, Estado, Descripcion) 
        VALUES (:columna1, :columna2, :columna4, :columna3)";

        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':columna1', $valorColumna1);
        $stmt->bindParam(':columna2', $valorColumna2);
        $stmt->bindParam(':columna4', $valorColumna4);
        $stmt->bindParam(':columna3', $valorColumna3);
    
        $stmt->execute();




        // Verificar si se agrego el registro
        if ($stmt->rowCount() > 0) {
            $alerta = "<script>Swal.fire({
                title: 'Creación Exitosa!',
                text: 'Se creó una nueva promoción.',
                icon: 'success'
            }).then(() => {
                window.location.href = 'promociones';
            })</script>";
        } else {
            $alerta = "<script>Swal.fire({
                title: 'Error!',
                text: 'Se tuvo inconvenientes en la creación de la promoción.',
                icon: 'error'
            }).then(() => {
                window.location.href = 'promociones';
            })</script>";
        }
    } catch (PDOException $e) {
        $alerta = "<script>Swal.fire({
            title: 'Error!',
            text: 'Ocurrió un error en el servidor: " . htmlspecialchars($e->getMessage()) . "',
            icon: 'error'
        })</script>";
    }

    // Cerrar la conexión a la base de datos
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
    <title>Actualización</title>
    <script src="part/sweetalert2@11.js"></script>
</head>

<body>
    <?php echo $alerta; ?>
</body>

</html>