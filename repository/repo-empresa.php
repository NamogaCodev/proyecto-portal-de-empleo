<?php
namespace repository;

use config\Connection;
use model\Empresa;
use PDO;

class EmpresaRepository {
    private $conn;

    public function __construct() {
        $this->conn = Connection::connect();
    }

    public function getAll() {
        $stmt = $this->conn->query("SELECT * FROM empresa");
        $empresas = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $empresas[] = new Empresa(
                $row['id'],
                $row['nombre'],
                $row['telefono'],
                $row['direccion'],
                $row['nombre_persona'],
                $row['telefono_persona'],
                $row['logo'],
                $row['user_id']
            );
        }

        return $empresas;
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM empresa WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        $empresa = null;

        if ($row) {
            $empresa = new Empresa(
                $row['id'],
                $row['nombre'],
                $row['telefono'],
                $row['direccion'],
                $row['nombre_persona'],
                $row['telefono_persona'],
                $row['logo'],
                $row['user_id']
            );
        }

        return $empresa;
    }

    public function save(Empresa $empresa) {
        $result = false;

        if ($empresa->getId()) {
            // UPDATE
            $stmt = $this->conn->prepare("
                UPDATE empresa
                SET nombre = ?, telefono = ?, direccion = ?, nombre_persona = ?, telefono_persona = ?, logo = ?, user_id = ?
                WHERE id = ?
            ");

            $result = $stmt->execute([
                $empresa->getNombre(),
                $empresa->getTelefono(),
                $empresa->getDireccion(),
                $empresa->getNombrePersona(),
                $empresa->getTelefonoPersona(),
                $empresa->getLogo(),
                $empresa->getUserId(),
                $empresa->getId()
            ]);
        } else {
            // INSERT
            $stmt = $this->conn->prepare("
                INSERT INTO empresa (nombre, telefono, direccion, nombre_persona, telefono_persona, logo, user_id)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");

            $result = $stmt->execute([
                $empresa->getNombre(),
                $empresa->getTelefono(),
                $empresa->getDireccion(),
                $empresa->getNombrePersona(),
                $empresa->getTelefonoPersona(),
                $empresa->getLogo(),
                $empresa->getUserId()
            ]);

            if ($result) {
                $empresa->setId($this->conn->lastInsertId());
            }
        }

        return $result;
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM empresa WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
