<?php
namespace repository;

use config\Connection;
use model\Solicitud;
use PDO;

class SolicitudRepository {
    private $conn;

    public function __construct() {
        $this->conn = Connection::connect();
    }

    public function getAll() {
        $stmt = $this->conn->query("SELECT * FROM solicitud");
        $solicitudes = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $solicitudes[] = new Solicitud(
                $row['id'],
                $row['fecha_solicitud'],
                $row['finalizado'],
                $row['alumno_id'],
                $row['oferta_id']
            );
        }

        return $solicitudes;
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM solicitud WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        $solicitud = null;

        if ($row) {
            $solicitud = new Solicitud(
                $row['id'],
                $row['fecha_solicitud'],
                $row['finalizado'],
                $row['alumno_id'],
                $row['oferta_id']
            );
        }

        return $solicitud;
    }

    public function save(Solicitud $solicitud) {
        $result = false;

        if ($solicitud->getId()) {
            $stmt = $this->conn->prepare("
                UPDATE solicitud
                SET fecha_solicitud = ?, finalizado = ?, alumno_id = ?, oferta_id = ?
                WHERE id = ?
            ");

            $result = $stmt->execute([
                $solicitud->getFechaSolicitud(),
                $solicitud->getFinalizado(),
                $solicitud->getAlumnoId(),
                $solicitud->getOfertaId(),
                $solicitud->getId()
            ]);
        } else {
            $stmt = $this->conn->prepare("
                INSERT INTO solicitud (fecha_solicitud, finalizado, alumno_id, oferta_id)
                VALUES (?, ?, ?, ?)
            ");

            $result = $stmt->execute([
                $solicitud->getFechaSolicitud(),
                $solicitud->getFinalizado(),
                $solicitud->getAlumnoId(),
                $solicitud->getOfertaId()
            ]);

            if ($result) {
                $solicitud->setId($this->conn->lastInsertId());
            }
        }

        return $result;
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM solicitud WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
