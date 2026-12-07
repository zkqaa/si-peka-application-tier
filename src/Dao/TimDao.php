<?php
namespace App\Dao;

class TimDao extends BaseDao {
    protected string $table = 'tim';

    public function findAllDetailed(): array {
        $sql = "SELECT t.*, cg.nama_game, cg.singkatan AS singkatan_game
                FROM tim t
                LEFT JOIN cabang_game cg ON t.id_game = cg.id
                ORDER BY t.id ASC";
        return $this->db->query($sql)->fetchAll();
    }

    public function insert(array $data): int {
        $sql = "INSERT INTO tim (id_game, nama_tim, singkatan_tim, kapten, kontak, status_bayar, active)
                VALUES (:id_game, :nama_tim, :singkatan_tim, :kapten, :kontak, :status_bayar, :active)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id_game'       => $data['id_game'],
            ':nama_tim'      => $data['nama_tim'],
            ':singkatan_tim' => $data['singkatan_tim'],
            ':kapten'        => $data['kapten'],
            ':kontak'        => $data['kontak'],
            ':status_bayar'  => isset($data['status_bayar']) ? strtoupper($data['status_bayar']) : 'BELUM_LUNAS',
            ':active'        => isset($data['active']) ? (int) (bool) $data['active'] : 1
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool {
        $sql = "UPDATE tim
                SET id_game = :id_game, nama_tim = :nama_tim, singkatan_tim = :singkatan_tim,
                    kapten = :kapten, kontak = :kontak, status_bayar = :status_bayar, active = :active
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'            => $id,
            ':id_game'       => $data['id_game'],
            ':nama_tim'      => $data['nama_tim'],
            ':singkatan_tim' => $data['singkatan_tim'],
            ':kapten'        => $data['kapten'],
            ':kontak'        => $data['kontak'],
            ':status_bayar'  => isset($data['status_bayar']) ? strtoupper($data['status_bayar']) : 'BELUM_LUNAS',
            ':active'        => isset($data['active']) ? (int) (bool) $data['active'] : 1
        ]);
    }
}
