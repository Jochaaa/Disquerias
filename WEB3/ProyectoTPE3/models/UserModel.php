<?php

require_once 'config.php'; 

class UserModel {
    private $db;

    public function __construct() {
        $this->connect();
    }

    private function connect() {
        try {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
            $this->db = new PDO($dsn, DB_USER, DB_PASS);
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Error de conexión a la base de datos (UserModel): " . $e->getMessage());
        }
    }

    public function getUserByUsername($username) {
        $query = "SELECT * FROM usuarios WHERE nombre_usuario = ?";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute([$username]);
        
        return $stmt->fetch(PDO::FETCH_OBJ);
    }
}
?>