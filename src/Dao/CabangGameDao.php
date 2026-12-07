<?php
namespace App\Dao;

class CabangGameDao extends BaseDao {
    protected string $table = 'cabang_game';

    public function insert(array $data): int {
        $sql = "INSERT INTO cabang_game (nama_game, singkatan, ukuran_tim_inti, biaya_registrasi, active)
                VALUES (:nama_game, :singkatan, :ukuran_tim_inti, :biaya_registrasi, :active)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':nama_game'        => $data['nama_game'],
            ':singkatan'        => $data['singkatan'],
            ':ukuran_tim_inti'  => $data['ukuran_tim_inti'],
            ':biaya_registrasi' => $data['biaya_registrasi'] ?? 0.00,
            ':active'           => isset($data['active']) ? (int) (bool) $data['active'] : 1
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool {
        $sql = "UPDATE cabang_game
                SET nama_game = :nama_game, singkatan = :singkatan, ukuran_tim_inti = :ukuran_tim_inti,
                    biaya_registrasi = :biaya_registrasi, active = :active
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'               => $id,
            ':nama_game'        => $data['nama_game'],
            ':singkatan'        => $data['singkatan'],
            ':ukuran_tim_inti'  => $data['ukuran_tim_inti'],
            ':biaya_registrasi' => $data['biaya_registrasi'] ?? 0.00,
            ':active'           => isset($data['active']) ? (int) (bool) $data['active'] : 1
        ]);
    }
}
