<?php
namespace repository;

use config\Connection;
use model\Rol;
use PDO;

class RolRepository {
    private $conn;

    public function __construct() {
        $this->conn = Connection::connect();
    }

    public function getAll() {
        $stmt = $this->conn->query("SELECT * FROM rol");
        $roles = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $roles[] = new Rol(
                $row['id'],
                $row['nombre_rol']
            );
        }

        return $roles;
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM rol WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        $rol = null;

        if ($row) {
            $rol = new Rol(
                $row['id'],
                $row['nombre_rol']
            );
        }

        return $rol;
    }

    public function save(Rol $rol) {
        $result = false;

        if ($rol->getId()) {
            $stmt = $this->conn->prepare("
                UPDATE rol
                SET nombre_rol = ?
                WHERE id = ?
            ");

            $result = $stmt->execute([
                $rol->getNombreRol(),
                $rol->getId()
            ]);
        } else {
            $stmt = $this->conn->prepare("
                INSERT INTO rol (nombre_rol)
                VALUES (?)
            ");

            $result = $stmt->execute([
                $rol->getNombreRol()
            ]);

            if ($result) {
                $rol->setId($this->conn->lastInsertId());
            }
        }

        return $result;
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM rol WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
