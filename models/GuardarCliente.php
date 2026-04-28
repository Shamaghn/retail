<?php
include_once "config/db.php";

$alerta = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Recibir los valores del formulario
    $id = $_POST["id"];
    $Nombre = $_POST["Nombre"];
    $Departamento = $_POST["Departamento"];
    $Municipio = $_POST["Municipio"];
    $Direccion = $_POST["Direccion"];
    $email = $_POST["email"];
    $Telefono = $_POST["Telefono"];

    try {
        // Verificar si la identidad ya existe
        $verificar = $pdo->prepare("SELECT COUNT(*) FROM Clientes WHERE Identidad = :identidad");
        $verificar->bindParam(':identidad', $id);
        $verificar->execute();
        $existe = $verificar->fetchColumn();

        if ($existe > 0) {
            // Cliente ya existe
            $alerta = "<script>Swal.fire({
                title: 'Cliente existente',
                text: 'Este cliente ya se encuentra registrado.',
                icon: 'info'
            }).then(() => {
                window.location.href = 'clientes';
            })</script>";
        } else {
            // Insertar nuevo cliente
            $query = "INSERT INTO Clientes (Identidad, NombreCliente, Departamento, Municipio, Direccion, Email, Telefono) 
            VALUES (:columna1, :columna2, :columna3, :columna4, :columna5, :columna6, :columna7)";

            $stmt = $pdo->prepare($query);
            $stmt->bindParam(':columna1', $id);
            $stmt->bindParam(':columna2', $Nombre);
            $stmt->bindParam(':columna3', $Departamento);
            $stmt->bindParam(':columna4', $Municipio);
            $stmt->bindParam(':columna5', $Direccion);
            $stmt->bindParam(':columna6', $email);
            $stmt->bindParam(':columna7', $Telefono);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $alerta = "<script>Swal.fire({
                    title: 'Creación Exitosa!',
                    text: 'Se creó el Cliente correctamente.',
                    icon: 'success'
                }).then(() => {
                    window.location.href = 'clientes';
                })</script>";
            } else {
                $alerta = "<script>Swal.fire({
                    title: 'Error!',
                    text: 'No se insertó el registro.',
                    icon: 'error'
                })</script>";
            }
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
    <title>Actualización</title>
    <script src="part/sweetalert2@11.js"></script>
</head>
<body>
    <?php echo $alerta; ?>
</body>
</html>
