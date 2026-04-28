<?php
include_once "config/db.php";

$alerta = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Recibir los valores del formulario
    $CodRetail = $_POST["CodRetail"];
    $CodMaestro = $_POST["CodMaestro"];
    $NombreProducto = $_POST["NombreProducto"];
    $PrecioVenta = $_POST["PrecioVenta"]; // El valor del campo que deseas actualizar
    $PrecioCompra = $_POST["PrecioCompra"];
    $Categoria = $_POST["Categoria"];
    $Peso = $_POST["Peso"];
    $Stock = $_POST["Stock"];


    try {

        $valorColumna1 = $CodRetail;
        $valorColumna2 = $CodMaestro;
        $valorColumna3 = $NombreProducto;
        $valorColumna4 = $PrecioVenta;
        $valorColumna5 = $PrecioCompra;
        $valorColumna6 = $Categoria;
        $valorColumna7 = $Peso;
        $valorColumna8 = $Stock;





        $query = "INSERT INTO Productos ( CodigoRetail, CodigoMaestro, NombreProducto, PrecioCompra, PrecioVenta, Categoria, Peso, Stock) 
        VALUES (:columna1, :columna2, :columna3, :columna5, :columna4, :columna6, :columna7, :columna8)";

        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':columna1', $valorColumna1);
        $stmt->bindParam(':columna2', $valorColumna2);
        $stmt->bindParam(':columna3', $valorColumna3);
        $stmt->bindParam(':columna5', $valorColumna5);

        $stmt->bindParam(':columna4', $valorColumna4);
        $stmt->bindParam(':columna6', $valorColumna6);
        $stmt->bindParam(':columna7', $valorColumna7);
        $stmt->bindParam(':columna8', $valorColumna8);
        $stmt->execute();




        // Verificar si se actualizó el registro
        if ($stmt->rowCount() > 0) {
            $alerta = "<script>Swal.fire({
                title: 'Actualización Exitosa!',
                text: 'Se actualizó el motivo correctamente.',
                icon: 'success'
            }).then(() => {
                window.location.href = 'RegistroProductos';
            })</script>";
        } else {
            $alerta = "<script>Swal.fire({
                title: 'Error!',
                text: 'No se encontró el registro o no hubo cambios.',
                icon: 'error'
            }).then(() => {
                window.location.href = 'RegistroProductos';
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