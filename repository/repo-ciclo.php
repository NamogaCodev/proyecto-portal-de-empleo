<?php
namespace repository;

use config\Connection;
use model\Ciclo;
use PDO;

class CicloRepository {
    private $conn;

    public function __construct() {
        $this->conn = Connection::connect();
    }

    public function getAll() {
        $stmt = $this->conn->query("SELECT * FROM ciclo");
        $ciclos = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $ciclos[] = new Ciclo(
                $row['id'],
                $row['nombre'],
                $row['nivel'],
                $row['familia']
            );
        }

        return $ciclos;
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM ciclo WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        $ciclo = null;

        if ($row) {
            $ciclo = new Ciclo(
                $row['id'],
                $row['nombre'],
                $row['nivel'],
                $row['familia']
            );
        }

        return $ciclo;
    }

    public function save(Ciclo $ciclo) {
        $result = false;

        if ($ciclo->getId()) {
            // UPDATE
            $stmt = $this->conn->prepare("
                UPDATE ciclo
                SET nombre = ?, nivel = ?, familia = ?
                WHERE id = ?
            ");

            $result = $stmt->execute([
                $ciclo->getNombre(),
                $ciclo->getNivel(),
                $ciclo->getFamilia(),
                $ciclo->getId()
            ]);
        } else {
            // INSERT
            $stmt = $this->conn->prepare("
                INSERT INTO ciclo (nombre, nivel, familia)
                VALUES (?, ?, ?)
            ");

            $result = $stmt->execute([
                $ciclo->getNombre(),
                $ciclo->getNivel(),
                $ciclo->getFamilia()
            ]);

            if ($result) {
                $ciclo->setId($this->conn->lastInsertId());
            }
        }

        return $result;
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM ciclo WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
