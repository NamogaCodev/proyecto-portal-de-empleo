<?php
namespace repository;

use config\Connection;
use model\Alumno;
use PDO;

class AlumnoRepository {
    private $conn;

    public function __construct() {
        $this->conn = Connection::connect();
    }

    public function getAll(): array {
        $stmt = $this->conn->query("SELECT * FROM alumno");
        $alumnos = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $alumnos[] = new Alumno(
                $row['id'],
                $row['nombre'],
                $row['apellidos'],
                $row['direccion'],
                $row['foto'],
                $row['cv'],
                $row['user_id']
            );
        }

        return $alumnos;
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM alumno WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        $alumno = null;

        if ($row) {
            $alumno = new Alumno(
                $row['id'],
                $row['nombre'],
                $row['apellidos'],
                $row['direccion'],
                $row['foto'],
                $row['cv'],
                $row['user_id']
            );
        }

        return $alumno;
    }

    public function save(Alumno $alumno) {
        $result = false;

        if ($alumno->getId()) {
            // UPDATE
            $stmt = $this->conn->prepare("
                UPDATE alumno
                SET nombre = ?, apellidos = ?, direccion = ?, foto = ?, cv = ?, user_id = ?
                WHERE id = ?
            ");

            $result = $stmt->execute([
                $alumno->getNombre(),
                $alumno->getApellidos(),
                $alumno->getDireccion(),
                $alumno->getFoto(),
                $alumno->getCv(),
                $alumno->getUserId(),
                $alumno->getId()
            ]);
        } else {
            // INSERT
            $stmt = $this->conn->prepare("
                INSERT INTO alumno (nombre, apellidos, direccion, foto, cv, user_id)
                VALUES (?, ?, ?, ?, ?, ?)
            ");

            $result = $stmt->execute([
                $alumno->getNombre(),
                $alumno->getApellidos(),
                $alumno->getDireccion(),
                $alumno->getFoto(),
                $alumno->getCv(),
                $alumno->getUserId()
            ]);

            if ($result) {
                $alumno->setId($this->conn->lastInsertId());
            }
        }

        return $result;
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM alumno WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
