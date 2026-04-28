<?php
include_once "config/db.php";

$alerta = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recibir los valores del formulario
    $contrasena = trim($_POST["contrasena"]);
    $contrasena2 = trim($_POST["contrasena2"]);
    $n = trim($_POST["user"]);

    if ($contrasena !== $contrasena2) {
        $alerta = "<script>Swal.fire({
            title: 'Error!',
            text: 'Las contraseñas no coinciden.',
            icon: 'error'
        }).then(() => {
                    window.location.href = 'CambioContraseña';
                })</script>";
    } else {
        try {
            // Hash de la nueva contraseña
            $hashed_password = password_hash($contrasena, PASSWORD_BCRYPT); // Cifrado seguro

            $query = "UPDATE Users SET Contrasena = :contrasena WHERE Usuario = :Usuario";
            $stmt = $pdo->prepare($query);
            $stmt->bindParam(':contrasena', $hashed_password);
            $stmt->bindParam(':Usuario', $n);  // Asegúrate de que $n tenga el valor correcto para el nombre de usuario

            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $alerta = "<script>Swal.fire({
                    title: 'Actualización Exitosa!',
                    text: 'Se actualizó la contraseña correctamente.',
                    icon: 'success'
                }).then(() => {
                    window.location.href = 'CambioContraseña';
                })</script>";
            } else {
                $alerta = "<script>Swal.fire({
                    title: 'Error!',
                    text: 'No se encontró el registro o no hubo cambios.',
                    icon: 'error'
                }).then(() => {
                    window.location.href = 'CambioContraseña';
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
    }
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