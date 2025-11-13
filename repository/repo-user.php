<?php
namespace repository;

use config\Connection;
use model\User;
use PDO;

class UserRepository {
    private $conn;

    public function __construct() {
        $this->conn = Connection::connect();
    }

    public function getAll() {
        $stmt = $this->conn->query("SELECT * FROM user");
        $users = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $users[] = new User(
                $row['id'],
                $row['user_name'],
                $row['password'],
                $row['rol_id']
            );
        }

        return $users;
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM user WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        $user = null;

        if ($row) {
            $user = new User(
                $row['id'],
                $row['user_name'],
                $row['password'],
                $row['rol_id']
            );
        }

        return $user;
    }

    public function getByUserName($user_name) {
        $stmt = $this->conn->prepare("SELECT * FROM user WHERE user_name = ?");
        $stmt->execute([$user_name]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        $user = null;

        if ($row) {
            $user = new User(
                $row['id'],
                $row['user_name'],
                $row['password'],
                $row['rol_id']
            );
        }

        return $user;
    }

    public function save(User $user) {
        $result = false;

        if ($user->getId()) {
            $stmt = $this->conn->prepare("
                UPDATE user
                SET user_name = ?, password = ?, rol_id = ?
                WHERE id = ?
            ");

            $result = $stmt->execute([
                $user->getUserName(),
                $user->getPassword(),
                $user->getRolId(),
                $user->getId()
            ]);
        } else {
            $stmt = $this->conn->prepare("
                INSERT INTO user (user_name, password, rol_id)
                VALUES (?, ?, ?)
            ");

            $result = $stmt->execute([
                $user->getUserName(),
                $user->getPassword(),
                $user->getRolId()
            ]);

            if ($result) {
                $user->setId($this->conn->lastInsertId());
            }
        }

        return $result;
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM user WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
