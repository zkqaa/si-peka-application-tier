<?php
namespace App\Dao;

class UserDao extends BaseDao {
    protected string $table = 'user';

    public function findAll(): array {
        $sql = "SELECT u.id, u.id_role, r.nama_role, r.akses_kas, u.username, u.nama, u.active
                FROM user u
                LEFT JOIN role r ON u.id_role = r.id
                ORDER BY u.id ASC";
        return $this->db->query($sql)->fetchAll();
    }

    public function findById(int $id): ?array {
        $sql = "SELECT u.id, u.id_role, r.nama_role, r.akses_kas, u.username, u.nama, u.active
                FROM user u
                LEFT JOIN role r ON u.id_role = r.id
                WHERE u.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function insert(array $data): int {
        $sql = "INSERT INTO user (id_role, username, password, nama, active)
                VALUES (:id_role, :username, :password, :nama, :active)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id_role'  => $data['id_role'],
            ':username' => $data['username'],
            ':password' => $data['password'],
            ':nama'     => $data['nama'],
            ':active'   => isset($data['active']) ? (int) (bool) $data['active'] : 1
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool {
        if (!empty($data['password'])) {
            $sql = "UPDATE user
                    SET id_role = :id_role, username = :username, password = :password, nama = :nama, active = :active
                    WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':id'       => $id,
                ':id_role'  => $data['id_role'],
                ':username' => $data['username'],
                ':password' => $data['password'],
                ':nama'     => $data['nama'],
                ':active'   => isset($data['active']) ? (int) (bool) $data['active'] : 1
            ]);
        }

        $sql = "UPDATE user
                SET id_role = :id_role, username = :username, nama = :nama, active = :active
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'       => $id,
            ':id_role'  => $data['id_role'],
            ':username' => $data['username'],
            ':nama'     => $data['nama'],
            ':active'   => isset($data['active']) ? (int) (bool) $data['active'] : 1
        ]);
    }
}
