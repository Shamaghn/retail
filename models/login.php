<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start(); // Asegurar que la sesión esté iniciada
include_once "config/db.php";

// Verificar si el PDO está disponible
if (!isset($pdo)) {
    die("Error: No se pudo conectar a la base de datos.");
}

$alerta = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombreUsuario = trim($_POST['username']);
    $contrasena = trim($_POST['password']);

    try {
        $query = "SELECT Identidad, Contrasena, Perfil FROM Users WHERE Usuario = :Usuario";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':Usuario', $nombreUsuario, PDO::PARAM_STR);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
          
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $hashed_password = $row['Contrasena'];

            if (password_verify($contrasena, $hashed_password)) {
               
                session_regenerate_id(true);
                $newSessionId = session_id();
              

                $_SESSION['session_id'] = $newSessionId;
                $_SESSION['Usuario'] = $nombreUsuario;

             

                $updateQuery = "UPDATE Users SET session_id = :session_id WHERE Identidad = :id";
                $updateStmt = $pdo->prepare($updateQuery);
                $updateStmt->bindParam(':session_id', $newSessionId, PDO::PARAM_STR);
                $updateStmt->bindParam(':id', $row['Identidad'], PDO::PARAM_INT);

                if ($updateStmt->execute()) {
                    if ($p=='Administrador'){
 header("Location: home");
  exit(); // Asegurar que el script se detenga después de la redirección
                    } else{
header("Location: vendedor");
  exit(); // Asegurar que el script se detenga después de la redirección

                    }
                   
                   
                } else {
                    echo "Error al actualizar session_id.<br>";
                }
            } else {
                $alerta = "<script>Swal.fire({
                    title: 'Error!',
                    text: 'Usuario/contraseña incorrectos!',
                    icon: 'error'
                }).then(() => {
                    window.location.href = '$_SERVER[HTTP_REFERER]';
                })</script>";
            }
        } else {
            $alerta = "<script>Swal.fire({
                title: 'Error!',
                text: 'Usuario/contraseña incorrectos!',
                icon: 'error'
            }).then(() => {
                window.location.href = '$_SERVER[HTTP_REFERER]';
            })</script>";
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }

    $pdo = null;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <title>Login</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <?php echo $alerta; ?>
</body>

</html>