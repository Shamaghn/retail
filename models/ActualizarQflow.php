<?php
include_once "config/db.php";

$alerta = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Recibir los valores del formulario
    $id = $_POST["id"];
    $contrato = $_POST["contrato"];
    $qflow = $_POST["qflow"];
    $motivo = $_POST["Motivo"]; // El valor del campo que deseas actualizar
    $comentario = $_POST["comentario"];
    $pmonto = $_POST["pmonto"];
    $Fcqflow = $_POST["Fcqflow"];
    $montol = $_POST["montol"];


    try {

        $valorColumna1 = $qflow;
        $valorColumna2 = $contrato;
        $valorColumna3 = $id;
        $valorColumna4 = $comentario;
        $valorColumna5 = $pmonto;
        $valorColumna6 = $montol;

        // Realizar la actualización del campo Motivo
        $query = "UPDATE QflowFraudes 
                  SET Motivo = :motivo,
                  FechaCierreQ = :Fcqflow,
                  MontoPenalizacion = :pmonto,
                  Monto = :montol
                  WHERE QFlow = :qflow";

        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':motivo', $motivo);
        $stmt->bindParam(':qflow', $qflow);
        $stmt->bindParam(':Fcqflow', $Fcqflow);
        $stmt->bindParam(':pmonto', $pmonto);
        $stmt->bindParam(':montol', $montol);
        // Ejecutar la consulta
        $stmt->execute();



        $query2 = "INSERT INTO Seguimientos (QFlow, Contrato, Identidad, Comentario ) 
        VALUES (:columna1, :columna2, :columna3, :columna4)";

        $stmt2 = $pdo->prepare($query2);
        $stmt2->bindParam(':columna1', $valorColumna1);
        $stmt2->bindParam(':columna2', $valorColumna2);
        $stmt2->bindParam(':columna3', $valorColumna3);
        $stmt2->bindParam(':columna4', $valorColumna4);
        $stmt2->execute();




        // Verificar si se actualizó el registro
        if ($stmt->rowCount() > 0) {
            $alerta = "<script>Swal.fire({
                title: 'Actualización Exitosa!',
                text: 'Se actualizó el motivo correctamente.',
                icon: 'success'
            }).then(() => {
                window.location.href = 'BuscarSeguimientoQflow';
            })</script>";
        } else {
            $alerta = "<script>Swal.fire({
                title: 'Error!',
                text: 'No se encontró el registro o no hubo cambios.',
                icon: 'error'
            }).then(() => {
                window.location.href = 'BuscarSeguimientoQflow';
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