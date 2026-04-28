<?php
require_once "models/LoginModel.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $usuario = trim($_POST['username']);
    $password = trim($_POST['password']);

    $model = new LoginModel();
    $token = $model->login($usuario, $password);

    if ($token) {

        setcookie(
            'token',
            $token,
            time() + JWT_EXPIRE,
            '/',
            '',
            false,
            true // HTTPOnly
        );

        header("Location: home");
        exit;

    } else {
        echo "<script>
            Swal.fire('Error','Usuario o contraseña incorrectos','error')
        </script>";
    }
}
