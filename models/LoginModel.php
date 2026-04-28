<?php
require_once "config/db.php";
require_once "config/jwt.php";
require_once "helpers/jwt_helper.php";

class LoginModel {

    public function login($usuario, $password) {
        global $pdo;

        $sql = "SELECT Identidad, Usuario, Contrasena, Perfil 
                FROM Users WHERE Usuario = :Usuario";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':Usuario', $usuario);
        $stmt->execute();

        if ($stmt->rowCount() === 0) {
            return false;
        }

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!password_verify($password, $user['Contrasena'])) {
            return false;
        }

        // Payload JWT
        $payload = [
            'iat' => time(),
            'exp' => time() + JWT_EXPIRE,
            'data' => [
                'id' => $user['Identidad'],
                'usuario' => $user['Usuario'],
                'perfil' => $user['Perfil']
            ]
        ];

        return jwt_encode($payload, JWT_SECRET);
    }
}
