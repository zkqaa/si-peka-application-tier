<?php
namespace App\Dao;

class KlasemenDao extends BaseDao {
    protected string $table = 'klasemen';

    public function findAllDetailed(): array {
        $sql = "SELECT k.*,
                       (k.menang * pt.poin_menang) AS poin_hitung,
                       fk.nama_fase, fk.tipe_fase,
                       pt.nama_turnamen, pt.poin_menang, pt.top_lolos_playoff,
                       t.nama_tim, t.singkatan_tim
                FROM klasemen k
                JOIN fase_kompetisi fk ON k.id_fase = fk.id
                JOIN pengaturan_turnamen pt ON fk.id_turnamen = pt.id
                JOIN tim t ON k.id_tim = t.id
                ORDER BY k.id_fase ASC, k.poin DESC, k.net_game_win DESC, k.game_win DESC, k.id ASC";
        return $this->db->query($sql)->fetchAll();
    }

    public function findPoinMenangByFase(int $idFase): int {
        $sql = "SELECT pt.poin_menang
                FROM fase_kompetisi fk
                JOIN pengaturan_turnamen pt ON fk.id_turnamen = pt.id
                WHERE fk.id = :id_fase
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_fase' => $idFase]);
        $row = $stmt->fetch();
        return $row ? (int) $row['poin_menang'] : 1;
    }

    public function insert(array $data): int {
        // net_game_win adalah generated column (game_win - game_lose), jangan diisi manual
        $sql = "INSERT INTO klasemen (id_fase, id_tim, main, menang, kalah, game_win, game_lose, poin)
                VALUES (:id_fase, :id_tim, :main, :menang, :kalah, :game_win, :game_lose, :poin)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id_fase'   => (int) $data['id_fase'],
            ':id_tim'    => (int) $data['id_tim'],
            ':main'      => (int) ($data['main'] ?? 0),
            ':menang'    => (int) ($data['menang'] ?? 0),
            ':kalah'     => (int) ($data['kalah'] ?? 0),
            ':game_win'  => (int) ($data['game_win'] ?? 0),
            ':game_lose' => (int) ($data['game_lose'] ?? 0),
            ':poin'      => (int) ($data['poin'] ?? 0)
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool {
        $sql = "UPDATE klasemen
                SET id_fase = :id_fase,
                    id_tim = :id_tim,
                    main = :main,
                    menang = :menang,
                    kalah = :kalah,
                    game_win = :game_win,
                    game_lose = :game_lose,
                    poin = :poin
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'        => $id,
            ':id_fase'   => (int) $data['id_fase'],
            ':id_tim'    => (int) $data['id_tim'],
            ':main'      => (int) ($data['main'] ?? 0),
            ':menang'    => (int) ($data['menang'] ?? 0),
            ':kalah'     => (int) ($data['kalah'] ?? 0),
            ':game_win'  => (int) ($data['game_win'] ?? 0),
            ':game_lose' => (int) ($data['game_lose'] ?? 0),
            ':poin'      => (int) ($data['poin'] ?? 0)
        ]);
    }
}
