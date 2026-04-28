<?php
include_once "config/db.php";

$alerta = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Recibir los valores del formulario
    $id = $_POST["id"];
    $NombrePromocion = $_POST["NombrePromocion"];
    $ProcentajePromocion = $_POST["PorcentajePromo"];
    $Estado = $_POST["Estado"]; 
    $Descripcion = $_POST["Descripcion"]; 
    


    try {

        $valorColumna1 = $id;
        $valorColumna2 = $NombrePromocion;
        $valorColumna3 = $ProcentajePromocion;
        $valorColumna4 = $Estado;
        $valorColumna5 = $Descripcion;


        // Realizar la actualización del campo Motivo
        $query = "UPDATE Promociones 
                  SET NombrePromocion = :NombrePromocion,
                  ProcentajePromocion = :ProcentajePromocion,
                  Descripcion = :Descripcion,
                  Estado = :Estado
                  WHERE contador = :id";

        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':NombrePromocion', $valorColumna2);
        $stmt->bindParam(':ProcentajePromocion', $valorColumna3);
        $stmt->bindParam(':Descripcion', $valorColumna5);
        $stmt->bindParam(':Estado', $valorColumna4);
        $stmt->bindParam(':id', $valorColumna1);

        // Ejecutar la consulta
        $stmt->execute();




        // Verificar si se actualizó el registro
        if ($stmt->rowCount() > 0) {
            $alerta = "<script>Swal.fire({
                title: 'Actualización Exitosa!',
                text: 'Se actualizó promoción correctamente.',
                icon: 'success'
            }).then(() => {
                window.location.href = 'promociones';
            })</script>";
        } else {
            $alerta = "<script>Swal.fire({
                title: 'Error!',
                text: 'No se encontró el registro o no hubo cambios.',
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