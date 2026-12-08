<?php
namespace App\Dao;

class PemainDao extends BaseDao {
    protected string $table = 'pemain';

    public function findAllDetailed(): array {
        $sql = "SELECT p.*, t.nama_tim, t.singkatan_tim
                FROM pemain p
                LEFT JOIN tim t ON p.id_tim = t.id
                ORDER BY p.id ASC";
        return $this->db->query($sql)->fetchAll();
    }

    public function insert(array $data): int {
        $sql = "INSERT INTO pemain (id_tim, nickname, nama_lengkap, role_ingame, is_inti)
                VALUES (:id_tim, :nickname, :nama_lengkap, :role_ingame, :is_inti)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id_tim'       => $data['id_tim'],
            ':nickname'     => $data['nickname'],
            ':nama_lengkap' => $data['nama_lengkap'],
            ':role_ingame'  => $data['role_ingame'],
            ':is_inti'      => isset($data['is_inti']) ? (int) (bool) $data['is_inti'] : 1
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool {
        $sql = "UPDATE pemain
                SET id_tim = :id_tim, nickname = :nickname, nama_lengkap = :nama_lengkap,
                    role_ingame = :role_ingame, is_inti = :is_inti
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'           => $id,
            ':id_tim'       => $data['id_tim'],
            ':nickname'     => $data['nickname'],
            ':nama_lengkap' => $data['nama_lengkap'],
            ':role_ingame'  => $data['role_ingame'],
            ':is_inti'      => isset($data['is_inti']) ? (int) (bool) $data['is_inti'] : 1
        ]);
    }
}
