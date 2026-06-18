<?php
require_once 'Database.php';

class ProductoManager {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getConnection();
    }

    public function obtenerTodos($busqueda = '') {
        $sql = "SELECT id, texto FROM productos WHERE texto LIKE :busqueda";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['busqueda' => "%$busqueda%"]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function guardar($texto) {
        $stmt = $this->pdo->prepare("INSERT INTO productos (texto) VALUES (:texto)");
        $stmt->execute(['texto' => $texto]);
    }

    public function borrar($id) {
        $stmt = $this->pdo->prepare("DELETE FROM productos WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }

    public function obtenerPorId($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM productos WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
