<?php
class Conexion
{
    private static $conexion;

    public static function obtenerConexion()
    {
        if (!isset(self::$conexion)) {
            require_once "config/db.php";  // Archivo con la configuración de la base de datos
            try {
                self::$conexion = new PDO($dsn, $usuario, $contrasena, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
                ]);
            } catch (PDOException $e) {
                die("Error de conexión: " . $e->getMessage());
            }
        }
        return self::$conexion;
    }

    public static function cerrarConexion()
    {
        self::$conexion = null;
    }
}
