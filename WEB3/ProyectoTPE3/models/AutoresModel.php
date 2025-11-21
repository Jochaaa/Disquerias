<?php
require_once 'config.php'; 

class AutoresModel {
    
    private $db;

    public function __construct() {
        try {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
            $this->db = new PDO($dsn, DB_USER, DB_PASS);
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            
            die("Error de conexión a la base de datos (AutoresModel): " . $e->getMessage());
        }
    }

    public function getAll() {
        $query = $this->db->prepare("SELECT * FROM autores ORDER BY nombre_autor ASC");
        $query->execute();
        return $query->fetchAll(PDO::FETCH_OBJ);
    }
    
    public function get($id) {
        $query = $this->db->prepare("SELECT * FROM autores WHERE ID_autor = ?");
        $query->execute([$id]);
        return $query->fetch(PDO::FETCH_OBJ);
    }
 
    public function save($nombre, $pais, $cantAlbumes) {
        $query = $this->db->prepare("INSERT INTO autores (nombre_autor, pais_autor, cant_albumes) VALUES (?, ?, ?)");
        $query->execute([$nombre, $pais, $cantAlbumes]);
        return $this->db->lastInsertId();
    }

    
    public function update($id, $nombre, $pais, $cantAlbumes) {
        $query = $this->db->prepare("UPDATE autores SET nombre_autor = ?, pais_autor = ?, cant_albumes = ? WHERE ID_autor = ?");
        $query->execute([$nombre, $pais, $cantAlbumes, $id]);
        return $query->rowCount();
    }

    public function delete($id) {
        $query = $this->db->prepare("DELETE FROM autores WHERE ID_autor = ?");
        $query->execute([$id]);
    }
}