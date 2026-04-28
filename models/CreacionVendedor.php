<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

$alerta = '';

include_once "config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'] ?? null;
    $Nombre = $_POST['Nombre'] ?? null;
    $Sexo = $_POST['Sexo'] ?? null;
    $Fnacimiento = $_POST['fnacimiento'] ?? null;
    $Departamento = $_POST["Departamento"] ?? null;
    $Ciudad = $_POST["Ciudad"] ?? null;
    $Direccion = $_POST["Direccion"] ?? null;
    $CodigoVendedor = $_POST["CodigoVendedor"] ?? null;
    $Usuario = $_POST["Usuario"] ?? null;
    $pass = $_POST["pass"] ?? null;
    $email = $_POST["email"] ?? null;
    $perfil = $_POST['perfil'] ?? null;
    $CodigoMaestro = $_POST['CodigoMaestro'] ?? null;

    $Estado = 1;

    try {
        if (!empty($Usuario) && !empty($pass) && !empty($email)) {
            // Verificar si el usuario ya existe
            $stmt_check = $pdo->prepare("SELECT COUNT(*) AS count FROM Users WHERE Usuario = :Usuario or Identidad = :id");
            $stmt_check->bindParam(':Usuario', $Usuario);
            $stmt_check->bindParam(':id', $id);
            $stmt_check->execute();
            $row = $stmt_check->fetch(PDO::FETCH_ASSOC);
            $count = $row['count'] ?? 0;

            if ($count > 0) {
                $alerta = "<script>Swal.fire({
                    title: 'Error!',
                    text: 'El nombre de usuario o identidad ya existe en la base de datos. Por favor, elige otro.',
                    icon: 'error'
                }).then(() => {
                    window.history.back();
                })</script>";
            } else {
                $hashed_password = password_hash($pass, PASSWORD_DEFAULT);

                $query = "INSERT INTO Users (Identidad, CodigoVendedor, Nombre, Sexo, FechaNacimiento, Departamento, Ciudad, Usuario, Contrasena, Email, Perfil, Direccion, CodigoMaestro, Estado ) 
                          VALUES (:Identidad, :CodigoVendedor, :Nombre, :Sexo, :FechaNacimiento, :Departamento, :Ciudad, :Usuario, :Contrasena, :Email, :Perfil, :Direccion, :CodigoMaestro, :Estado)";
                $stmt = $pdo->prepare($query);
                $stmt->bindParam(':Identidad', $id);
                $stmt->bindParam(':CodigoVendedor', $CodigoVendedor);
                $stmt->bindParam(':Nombre', $Nombre);
                $stmt->bindParam(':Sexo', $Sexo);
                $stmt->bindParam(':FechaNacimiento', $Fnacimiento);
                $stmt->bindParam(':Departamento', $Departamento);
                $stmt->bindParam(':Ciudad', $Ciudad);
                $stmt->bindParam(':Usuario', $Usuario);
                $stmt->bindParam(':Contrasena', $hashed_password);
                $stmt->bindParam(':Email', $email);
                $stmt->bindParam(':Perfil', $perfil);
                $stmt->bindParam(':Direccion', $Direccion);
                $stmt->bindParam(':CodigoMaestro', $CodigoMaestro);
                $stmt->bindParam(':Estado', $Estado);

                if ($stmt->execute()) {
                    $mail = new PHPMailer(true);

                    try {
                        $mail->isSMTP();
                        $mail->Host       = 'mail.dplushn.com';
                        $mail->SMTPAuth   = true;
                        $mail->Username   = 'pruebas@dplushn.com';
                        $mail->Password   = 'Temp%2024';
                        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                        $mail->Port       = 465;

                        $mail->setFrom('info@dplushn.com', 'Retail Pro');
                        $mail->addAddress($email, $Usuario);

                        $mail->isHTML(true);
                        $mail->Subject = 'Registro Exitoso!';
                        $mail->Body = 'Su usuario <b>' . htmlspecialchars($Usuario) . '</b> ha sido creado exitosamente en Retail Pro.<br>Contraseña: <b>' . htmlspecialchars($pass) . '</b><br>Puede ingresar a la plataforma desde el link: <a href="http://172.28.50.178/sirri">Acceder</a>';

                        $mail->send();
                        $alerta = "<script>Swal.fire({
                            title: 'Registro Exitoso!',
                            text: 'Se registró el usuario correctamente.',
                            icon: 'success'
                        }).then(() => {
                            window.history.back();
                        })</script>";
                    } catch (Exception $e) {
                        $alerta = "<script>Swal.fire({
                            title: 'Error!',
                            text: 'El correo no pudo ser enviado. Error: " . addslashes($mail->ErrorInfo) . "',
                            icon: 'error'
                        }).then(() => {
                            window.history.back();
                        })</script>";
                    }
                } else {
                    $alerta = "<script>Swal.fire({
                        title: 'Error!',
                        text: 'Ocurrió un problema al guardar los datos. Por favor, vuelve a intentarlo.',
                        icon: 'error'
                    }).then(() => {
                        window.history.back();
                    })</script>";
                }
            }
        } else {
            $alerta = "<script>Swal.fire({
                title: 'Error!',
                text: 'Por favor, completa todos los campos del formulario.',
                icon: 'error'
            }).then(() => {
                window.history.back();
            })</script>";
        }
    } catch (PDOException $e) {
        $alerta = "<script>Swal.fire({
            title: 'Error!',
            text: 'Error en la base de datos: " . addslashes($e->getMessage()) . "',
            icon: 'error'
        }).then(() => {
            window.history.back();
        })</script>";
    }
    $pdo = null;
} else {
    echo "Acceso no permitido.";
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
    <script src="part/sweetalert2@11.js"></script>
</head>

<body>
    <?php echo $alerta; ?>
</body>

</html>