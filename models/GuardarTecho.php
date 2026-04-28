<?php
include_once "config/db.php";

$alerta = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Recibir los valores del formulario
    $id = $_POST["Codigo"];
    $Techo = $_POST["Techo"];


    try {
 
            // Insertar nuevo cliente
            $query = "INSERT INTO Techos (CodigoVendedor,  Techo) 
            VALUES (:columna1, :columna2)";

            $stmt = $pdo->prepare($query);
            $stmt->bindParam(':columna1', $id);
            $stmt->bindParam(':columna2', $Techo);
    
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $alerta = "<script>Swal.fire({
                    title: 'Creación Exitosa!',
                    text: 'Se creó techo correctamente.',
                    icon: 'success'
                }).then(() => {
                    window.location.href = 'techo';
                })</script>";
            } else {
                $alerta = "<script>Swal.fire({
                    title: 'Error!',
                    text: 'No se insertó el registro.',
                    icon: 'error'
                })</script>";
            }
        }

    catch (PDOException $e) {
        $alerta = "<script>Swal.fire({
            title: 'Error!',
            text: 'Ocurrió un error en el servidor: " . htmlspecialchars($e->getMessage()) . "',
            icon: 'error'
        })</script>";
    }
}
    $pdo = null;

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
