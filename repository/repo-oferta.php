<?php
namespace repository;

use config\Connection;
use model\Oferta;
use PDO;

class OfertaRepository {
    private $conn;

    public function __construct() {
        $this->conn = Connection::connect();
    }

    public function getAll() {
        $stmt = $this->conn->query("SELECT * FROM oferta");
        $ofertas = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $ofertas[] = new Oferta(
                $row['id'],
                $row['fecha_oferta'],
                $row['fecha_fin_oferta'],
                $row['empresa_id']
            );
        }

        return $ofertas;
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM oferta WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        $oferta = null;

        if ($row) {
            $oferta = new Oferta(
                $row['id'],
                $row['fecha_oferta'],
                $row['fecha_fin_oferta'],
                $row['empresa_id']
            );
        }

        return $oferta;
    }

    public function save(Oferta $oferta) {
        $result = false;

        if ($oferta->getId()) {
            $stmt = $this->conn->prepare("
                UPDATE oferta
                SET fecha_oferta = ?, fecha_fin_oferta = ?, empresa_id = ?
                WHERE id = ?
            ");

            $result = $stmt->execute([
                $oferta->getFechaOferta(),
                $oferta->getFechaFinOferta(),
                $oferta->getEmpresaId(),
                $oferta->getId()
            ]);
        } else {
            $stmt = $this->conn->prepare("
                INSERT INTO oferta (fecha_oferta, fecha_fin_oferta, empresa_id)
                VALUES (?, ?, ?)
            ");

            $result = $stmt->execute([
                $oferta->getFechaOferta(),
                $oferta->getFechaFinOferta(),
                $oferta->getEmpresaId()
            ]);

            if ($result) {
                $oferta->setId($this->conn->lastInsertId());
            }
        }

        return $result;
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM oferta WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
