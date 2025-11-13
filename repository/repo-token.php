<?php
namespace repository;

use config\Connection;
use model\Token;
use PDO;

class TokenRepository {
    private $conn;

    public function __construct() {
        $this->conn = Connection::connect();
    }

    public function getAll() {
        $stmt = $this->conn->query("SELECT * FROM token");
        $tokens = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $tokens[] = new Token(
                $row['id'],
                $row['token'],
                $row['fecha_creacion'],
                $row['fecha_expiracion'],
                $row['activo']
            );
        }

        return $tokens;
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM token WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        $token = null;

        if ($row) {
            $token = new Token(
                $row['id'],
                $row['token'],
                $row['fecha_creacion'],
                $row['fecha_expiracion'],
                $row['activo']
            );
        }

        return $token;
    }

    public function save(Token $token) {
        $result = false;

        if ($token->getId()) {
            $stmt = $this->conn->prepare("
                UPDATE token
                SET token = ?, fecha_creacion = ?, fecha_expiracion = ?, activo = ?
                WHERE id = ?
            ");

            $result = $stmt->execute([
                $token->getToken(),
                $token->getFechaCreacion(),
                $token->getFechaExpiracion(),
                $token->getActivo(),
                $token->getId()
            ]);
        } else {
            $stmt = $this->conn->prepare("
                INSERT INTO token (token, fecha_creacion, fecha_expiracion, activo)
                VALUES (?, ?, ?, ?)
            ");

            $result = $stmt->execute([
                $token->getToken(),
                $token->getFechaCreacion(),
                $token->getFechaExpiracion(),
                $token->getActivo()
            ]);

            if ($result) {
                $token->setId($this->conn->lastInsertId());
            }
        }

        return $result;
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM token WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
