<?php
class Database {
    private static $host = "localhost:3306";
    private static $db_name = "smalcorcon";
    private static $username = "usrsmalcorcon";
    private static $password = "bbddalcorcon63";
    private static $conn;

    public static function getConnection() {
        if (self::$conn === null) {
            try {
                self::$conn = new PDO("mysql:host=" . self::$host . ";dbname=" . self::$db_name, self::$username, self::$password);
                self::$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                self::$conn->exec("set names utf8");
                //echo "Conexión establecida correctamente.<br>"; // Añade un mensaje de éxito
            } catch(PDOException $exception) {
                echo "Error de conexión: " . $exception->getMessage();
            }
        }
        return self::$conn;
    }
}

// Prueba la conexión
Database::getConnection();
?>
