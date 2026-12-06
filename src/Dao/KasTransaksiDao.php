<?php
namespace App\Dao;

class KasTransaksiDao extends BaseDao {
    protected string $table = 'kas_transaksi';

    public function findAllDetailed(): array {
        $sql = "SELECT kt.*, 
                       kk.nama_kategori, kk.jenis,
                       mp.keterangan AS metode_pembayaran, mp.beban_persen,
                       u.nama AS pencatat,
                       ROUND((kt.kas_masuk * (mp.beban_persen / 100)), 2) AS biaya_admin,
                       ROUND((kt.kas_masuk - (kt.kas_masuk * (mp.beban_persen / 100)) - kt.kas_keluar), 2) AS nominal_bersih
                FROM kas_transaksi kt
                JOIN kategori_kas kk ON kt.id_kategori_kas = kk.id
                JOIN metode_pembayaran mp ON kt.id_metode_pembayaran = mp.id
                JOIN user u ON kt.id_user = u.id
                ORDER BY kt.tanggal DESC, kt.waktu DESC, kt.id DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function insert(array $data): int {
        $sql = "INSERT INTO kas_transaksi 
                (no_transaksi, tanggal, waktu, id_kategori_kas, id_metode_pembayaran, id_validasi, id_user, keterangan, kas_masuk, kas_keluar)
                VALUES (:no_transaksi, :tanggal, :waktu, :id_kategori_kas, :id_metode_pembayaran, :id_validasi, :id_user, :keterangan, :kas_masuk, :kas_keluar)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':no_transaksi'         => $data['no_transaksi'],
            ':tanggal'              => $data['tanggal'],
            ':waktu'                => $data['waktu'] ?? date('H:i:s'),
            ':id_kategori_kas'      => $data['id_kategori_kas'],
            ':id_metode_pembayaran' => $data['id_metode_pembayaran'],
            ':id_validasi'          => $data['id_validasi'] ?? null,
            ':id_user'              => $data['id_user'],
            ':keterangan'           => $data['keterangan'] ?? '',
            ':kas_masuk'            => $data['kas_masuk'] ?? 0,
            ':kas_keluar'           => $data['kas_keluar'] ?? 0
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool {
        $sql = "UPDATE kas_transaksi 
                SET tanggal = :tanggal, waktu = :waktu, id_kategori_kas = :id_kategori_kas, 
                    id_metode_pembayaran = :id_metode_pembayaran, keterangan = :keterangan, 
                    kas_masuk = :kas_masuk, kas_keluar = :kas_keluar
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'                   => $id,
            ':tanggal'              => $data['tanggal'],
            ':waktu'                => $data['waktu'],
            ':id_kategori_kas'      => $data['id_kategori_kas'],
            ':id_metode_pembayaran' => $data['id_metode_pembayaran'],
            ':keterangan'           => $data['keterangan'],
            ':kas_masuk'            => $data['kas_masuk'] ?? 0,
            ':kas_keluar'           => $data['kas_keluar'] ?? 0
        ]);
    }
}