<?php
namespace App\Dao;

class PertandinganDao extends BaseDao {
    protected string $table = 'pertandingan';

    public function findAllDetailed(): array {
        $sql = "SELECT p.*,
                       fk.nama_fase, fk.tipe_fase,
                       pt.nama_turnamen,
                       ta.nama_tim AS nama_tim_a, ta.singkatan_tim AS singkatan_tim_a,
                       tb.nama_tim AS nama_tim_b, tb.singkatan_tim AS singkatan_tim_b,
                       tp.nama_tim AS nama_pemenang
                FROM pertandingan p
                JOIN fase_kompetisi fk ON p.id_fase = fk.id
                JOIN pengaturan_turnamen pt ON fk.id_turnamen = pt.id
                JOIN tim ta ON p.id_tim_a = ta.id
                JOIN tim tb ON p.id_tim_b = tb.id
                LEFT JOIN tim tp ON p.id_pemenang = tp.id
                ORDER BY p.tanggal DESC, p.waktu DESC, p.id DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function insert(array $data): int {
        $sql = "INSERT INTO pertandingan
                (id_fase, kode_match, babak, tanggal, waktu, id_tim_a, id_tim_b, skor_a, skor_b, best_of, status_match, id_pemenang)
                VALUES (:id_fase, :kode_match, :babak, :tanggal, :waktu, :id_tim_a, :id_tim_b, :skor_a, :skor_b, :best_of, :status_match, :id_pemenang)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id_fase'      => (int) $data['id_fase'],
            ':kode_match'   => $data['kode_match'],
            ':babak'        => $data['babak'],
            ':tanggal'      => $data['tanggal'],
            ':waktu'        => $data['waktu'],
            ':id_tim_a'     => (int) $data['id_tim_a'],
            ':id_tim_b'     => (int) $data['id_tim_b'],
            ':skor_a'       => (int) ($data['skor_a'] ?? 0),
            ':skor_b'       => (int) ($data['skor_b'] ?? 0),
            ':best_of'      => (int) ($data['best_of'] ?? 3),
            ':status_match' => strtoupper($data['status_match'] ?? 'TERJADWAL'),
            ':id_pemenang'  => isset($data['id_pemenang']) && $data['id_pemenang'] !== '' ? (int) $data['id_pemenang'] : null
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool {
        $sql = "UPDATE pertandingan
                SET id_fase = :id_fase,
                    kode_match = :kode_match,
                    babak = :babak,
                    tanggal = :tanggal,
                    waktu = :waktu,
                    id_tim_a = :id_tim_a,
                    id_tim_b = :id_tim_b,
                    skor_a = :skor_a,
                    skor_b = :skor_b,
                    best_of = :best_of,
                    status_match = :status_match,
                    id_pemenang = :id_pemenang
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'           => $id,
            ':id_fase'      => (int) $data['id_fase'],
            ':kode_match'   => $data['kode_match'],
            ':babak'        => $data['babak'],
            ':tanggal'      => $data['tanggal'],
            ':waktu'        => $data['waktu'],
            ':id_tim_a'     => (int) $data['id_tim_a'],
            ':id_tim_b'     => (int) $data['id_tim_b'],
            ':skor_a'       => (int) ($data['skor_a'] ?? 0),
            ':skor_b'       => (int) ($data['skor_b'] ?? 0),
            ':best_of'      => (int) ($data['best_of'] ?? 3),
            ':status_match' => strtoupper($data['status_match'] ?? 'TERJADWAL'),
            ':id_pemenang'  => isset($data['id_pemenang']) && $data['id_pemenang'] !== '' ? (int) $data['id_pemenang'] : null
        ]);
    }
}
