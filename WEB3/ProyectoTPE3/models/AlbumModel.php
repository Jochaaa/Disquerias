<?php
require_once 'config.php';

class AlbumModel {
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
            die("Error de conexión a la base de datos: " . $e->getMessage());
        }
    }

    public function getAllAlbumes($sort = 'nombre_album', $order = 'ASC') {
        $allowedFields = ['nombre_album', 'lanzamiento_album', 'cantidad_canciones', 'genero_album', 'ID_album'];
        
        if (!in_array($sort, $allowedFields)) {
            $sort = 'nombre_album';
        }

        if (strtoupper($order) !== 'DESC') {
            $order = 'ASC';
        }

        $query = $this->db->prepare("SELECT * FROM albumes ORDER BY $sort $order");
        $query->execute();
        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    public function get($id) {
        $query = $this->db->prepare("SELECT * FROM albumes WHERE ID_album = ?");
        $query->execute([$id]);
        return $query->fetch(PDO::FETCH_OBJ);
    }

    public function insertAlbum($nombre, $lanzamiento, $canciones, $genero, $id_autor) {
        $query = $this->db->prepare("INSERT INTO albumes (nombre_album, lanzamiento_album, cantidad_canciones, genero_album, ID_autor) VALUES (?, ?, ?, ?, ?)");
        $query->execute([$nombre, $lanzamiento, $canciones, $genero, $id_autor]);
        return $this->db->lastInsertId();
    }

    public function updateAlbum($id, $nombre, $lanzamiento, $canciones, $genero, $id_autor) {
        $query = $this->db->prepare("UPDATE albumes SET nombre_album = ?, lanzamiento_album = ?, cantidad_canciones = ?, genero_album = ?, ID_autor = ? WHERE ID_album = ?");
        $query->execute([$nombre, $lanzamiento, $canciones, $genero, $id_autor, $id]);
        return $query->rowCount(); 
    }
}