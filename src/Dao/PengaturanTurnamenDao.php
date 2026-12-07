<?php
namespace App\Dao;

class PengaturanTurnamenDao extends BaseDao {
    protected string $table = 'pengaturan_turnamen';

    public function findAllDetailed(): array {
        $sql = "SELECT pt.*, cg.nama_game, cg.singkatan AS singkatan_game
                FROM pengaturan_turnamen pt
                JOIN cabang_game cg ON pt.id_game = cg.id
                ORDER BY pt.id ASC";
        return $this->db->query($sql)->fetchAll();
    }

    public function insert(array $data): int {
        $sql = "INSERT INTO pengaturan_turnamen
                (id_game, nama_turnamen, poin_menang, poin_seri, poin_kalah, bo_liga, bo_playoff, top_lolos_playoff, ws_host, ws_port)
                VALUES (:id_game, :nama_turnamen, :poin_menang, :poin_seri, :poin_kalah, :bo_liga, :bo_playoff, :top_lolos_playoff, :ws_host, :ws_port)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id_game'           => (int) $data['id_game'],
            ':nama_turnamen'     => $data['nama_turnamen'],
            ':poin_menang'       => (int) ($data['poin_menang'] ?? 1),
            ':poin_seri'         => (int) ($data['poin_seri'] ?? 0),
            ':poin_kalah'        => (int) ($data['poin_kalah'] ?? 0),
            ':bo_liga'           => (int) ($data['bo_liga'] ?? 3),
            ':bo_playoff'        => (int) ($data['bo_playoff'] ?? 5),
            ':top_lolos_playoff' => (int) ($data['top_lolos_playoff'] ?? 4),
            ':ws_host'           => $data['ws_host'] ?? '127.0.0.1',
            ':ws_port'           => (int) ($data['ws_port'] ?? 3000)
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool {
        $sql = "UPDATE pengaturan_turnamen
                SET id_game = :id_game,
                    nama_turnamen = :nama_turnamen,
                    poin_menang = :poin_menang,
                    poin_seri = :poin_seri,
                    poin_kalah = :poin_kalah,
                    bo_liga = :bo_liga,
                    bo_playoff = :bo_playoff,
                    top_lolos_playoff = :top_lolos_playoff,
                    ws_host = :ws_host,
                    ws_port = :ws_port
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'                => $id,
            ':id_game'           => (int) $data['id_game'],
            ':nama_turnamen'     => $data['nama_turnamen'],
            ':poin_menang'       => (int) ($data['poin_menang'] ?? 1),
            ':poin_seri'         => (int) ($data['poin_seri'] ?? 0),
            ':poin_kalah'        => (int) ($data['poin_kalah'] ?? 0),
            ':bo_liga'           => (int) ($data['bo_liga'] ?? 3),
            ':bo_playoff'        => (int) ($data['bo_playoff'] ?? 5),
            ':top_lolos_playoff' => (int) ($data['top_lolos_playoff'] ?? 4),
            ':ws_host'           => $data['ws_host'] ?? '127.0.0.1',
            ':ws_port'           => (int) ($data['ws_port'] ?? 3000)
        ]);
    }
}
