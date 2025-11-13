<?php
namespace repository;

use config\Connection;
use model\Familia;
use PDO;

class FamiliaRepository {
    private $conn;

    public function __construct() {
        $this->conn = Connection::connect();
    }

    public function getAll() {
        $stmt = $this->conn->query("SELECT * FROM familia");
        $familias = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $familias[] = new Familia(
                $row['id'],
                $row['nombre']
            );
        }

        return $familias;
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM familia WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        $familia = null;

        if ($row) {
            $familia = new Familia(
                $row['id'],
                $row['nombre']
            );
        }

        return $familia;
    }

    public function save(Familia $familia) {
        $result = false;

        if ($familia->getId()) {
            $stmt = $this->conn->prepare("
                UPDATE familia
                SET nombre = ?
                WHERE id = ?
            ");

            $result = $stmt->execute([
                $familia->getNombre(),
                $familia->getId()
            ]);
        } else {
            $stmt = $this->conn->prepare("
                INSERT INTO familia (nombre)
                VALUES (?)
            ");

            $result = $stmt->execute([
                $familia->getNombre()
            ]);

            if ($result) {
                $familia->setId($this->conn->lastInsertId());
            }
        }

        return $result;
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM familia WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
