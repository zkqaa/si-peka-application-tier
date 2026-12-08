<?php
namespace App\Dao;

class FaseKompetisiDao extends BaseDao {
    protected string $table = 'fase_kompetisi';

    public function findAllDetailed(): array {
        $sql = "SELECT fk.*, pt.nama_turnamen, cg.nama_game, cg.singkatan AS singkatan_game
                FROM fase_kompetisi fk
                JOIN pengaturan_turnamen pt ON fk.id_turnamen = pt.id
                JOIN cabang_game cg ON pt.id_game = cg.id
                ORDER BY fk.id_turnamen ASC, fk.urutan ASC, fk.id ASC";
        return $this->db->query($sql)->fetchAll();
    }

    public function insert(array $data): int {
        $sql = "INSERT INTO fase_kompetisi (id_turnamen, nama_fase, tipe_fase, urutan, status)
                VALUES (:id_turnamen, :nama_fase, :tipe_fase, :urutan, :status)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id_turnamen' => (int) $data['id_turnamen'],
            ':nama_fase'   => $data['nama_fase'],
            ':tipe_fase'   => strtoupper($data['tipe_fase']),
            ':urutan'      => (int) ($data['urutan'] ?? 1),
            ':status'      => strtoupper($data['status'] ?? 'BELUM_MULAI')
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool {
        $sql = "UPDATE fase_kompetisi
                SET id_turnamen = :id_turnamen,
                    nama_fase = :nama_fase,
                    tipe_fase = :tipe_fase,
                    urutan = :urutan,
                    status = :status
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'          => $id,
            ':id_turnamen' => (int) $data['id_turnamen'],
            ':nama_fase'   => $data['nama_fase'],
            ':tipe_fase'   => strtoupper($data['tipe_fase']),
            ':urutan'      => (int) ($data['urutan'] ?? 1),
            ':status'      => strtoupper($data['status'] ?? 'BELUM_MULAI')
        ]);
    }
}
