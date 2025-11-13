<?php
    namespace config;
    
    class Connection {
        private static $link = "mysql:host=localhost;dbname=mitienda;charset=utf8mb4"; // le he quitado "charset=utf8mb4"dentro del link
        private static $user = "root";
        private static $pass = "1111";

        public static function connect() {
            try {
                $pdo = new PDO(self::$link, self::$user, self::$pass);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                return $pdo;
            } catch (PDOException $e) {
                throw new Exception("Error de conexión a la base de datos: " . $e->getMessage());
            }
        }
    }
?>