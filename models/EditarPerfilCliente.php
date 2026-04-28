<?php
include_once "config/db.php";

$alerta = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Recibir los valores del formulario
    $id = $_POST["Codigo"];
    $Nombre = $_POST["Nombre"];
    $Identidad = $_POST["Identidad"];
    $Sexo = $_POST["Sexo"];
    $FechaNacimiento = $_POST["FechaNacimiento"];
    $Departamento = $_POST["Departamento"];
    $Ciudad = $_POST["Ciudad"];
    $Email = $_POST["Email"];
    $Perfil = $_POST["Perfil"];
    $Direccion = $_POST["Direccion"];
    $Usuario = $_POST["Usuario"];
    $contador = $_POST["contador"];

    try {
        $query = "UPDATE Users SET 
                    Identidad = :Identidad,
                    CodigoVendedor = :CodigoVendedor,
                    Nombre = :Nombre,
                    Sexo = :Sexo,
                    FechaNacimiento = :FechaNacimiento,
                    Departamento = :Departamento,
                    Ciudad = :Ciudad,
                    Usuario = :Usuario,
                    Email = :Email,
                    Perfil = :Perfil,
                    Direccion = :Direccion
                  WHERE contador = :contador";

        $stmt = $pdo->prepare($query);

        $stmt->bindParam(':Identidad', $Identidad);
        $stmt->bindParam(':CodigoVendedor', $id);
        $stmt->bindParam(':Nombre', $Nombre);
        $stmt->bindParam(':Sexo', $Sexo);
        $stmt->bindParam(':FechaNacimiento', $FechaNacimiento);
        $stmt->bindParam(':Departamento', $Departamento);
        $stmt->bindParam(':Ciudad', $Ciudad);
        $stmt->bindParam(':Usuario', $Usuario);
        $stmt->bindParam(':Email', $Email);
        $stmt->bindParam(':Perfil', $Perfil);
        $stmt->bindParam(':Direccion', $Direccion);
        $stmt->bindParam(':contador', $contador);

        // Ejecutar la consulta
        $stmt->execute();

        // Verificar si se actualizó el registro
        if ($stmt->rowCount() > 0) {
            $alerta = "<script>Swal.fire({
                title: 'Actualización Exitosa!',
                text: 'Se actualizó el registro correctamente.',
                icon: 'success'
            }).then(() => {
                window.location.href = 'PerfilUsurios';
            })</script>";
        } else {
            $alerta = "<script>Swal.fire({
                title: 'Sin cambios!',
                text: 'No se encontró el registro o no hubo cambios.',
                icon: 'warning'
            }).then(() => {
                window.location.href = 'PerfilUsurios';
            })</script>";
        }
    } catch (PDOException $e) {
        $mensaje = htmlspecialchars($e->getMessage());
        $alerta = "<script>Swal.fire({
            title: 'Error!',
            text: 'Ocurrió un error en el servidor: $mensaje',
            icon: 'error'
        })</script>";
    }

    $pdo = null; // Cerrar conexión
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