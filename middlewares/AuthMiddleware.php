<?php
require_once "config/jwt.php";
require_once "helpers/jwt_helper.php";

class AuthMiddleware {

    public static function check($roles = []) {

        if (!isset($_COOKIE['token'])) {
            header("Location: login");
            exit;
        }

        $data = jwt_decode($_COOKIE['token'], JWT_SECRET);

        if (!$data) {
            header("Location: login");
            exit;
        }

        if (!empty($roles)) {
            if (!in_array($data['data']['perfil'], $roles)) {
                header("Location: no_autorizado");
                exit;
            }
        }

        return $data['data'];
    }
}
