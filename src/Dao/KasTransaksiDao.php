<?php
namespace App\Dao;

class KasTransaksiDao extends BaseDao {
    protected string $table = 'kas_transaksi';

    public function findAllDetailed(?string $awal = null, ?string $akhir = null, ?string $jenis = null): array {
        $conditions = [];
        $params = [];

        if ($awal !== null && $awal !== '') {
            $conditions[] = 'kt.tanggal >= :awal';
            $params[':awal'] = $awal;
        }
        if ($akhir !== null && $akhir !== '') {
            $conditions[] = 'kt.tanggal <= :akhir';
            $params[':akhir'] = $akhir;
        }
        if ($jenis !== null && $jenis !== '' && strtoupper($jenis) !== 'SEMUA') {
            $conditions[] = 'kk.jenis = :jenis';
            $params[':jenis'] = strtoupper($jenis);
        }

        $where = $conditions ? ('WHERE ' . implode(' AND ', $conditions)) : '';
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
                {$where}
                ORDER BY kt.tanggal DESC, kt.waktu DESC, kt.id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function insert(array $data): int {
        $masuk = (float) ($data['kas_masuk'] ?? 0);
        $keluar = (float) ($data['kas_keluar'] ?? 0);
        $persen = $this->findBebanPersen((int) $data['id_metode_pembayaran']);
        $admin = round($masuk * ($persen / 100), 2);
        $bersih = round($masuk - $admin - $keluar, 2);

        $sql = "INSERT INTO kas_transaksi
                (no_transaksi, tanggal, waktu, id_kategori_kas, id_metode_pembayaran, id_validasi, id_user, keterangan, kas_masuk, kas_keluar, biaya_admin, nominal_bersih)
                VALUES (:no_transaksi, :tanggal, :waktu, :id_kategori_kas, :id_metode_pembayaran, :id_validasi, :id_user, :keterangan, :kas_masuk, :kas_keluar, :biaya_admin, :nominal_bersih)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':no_transaksi'         => $data['no_transaksi'],
            ':tanggal'              => $data['tanggal'],
            ':waktu'                => $data['waktu'] ?? date('H:i:s'),
            ':id_kategori_kas'      => (int) $data['id_kategori_kas'],
            ':id_metode_pembayaran' => (int) $data['id_metode_pembayaran'],
            ':id_validasi'          => isset($data['id_validasi']) && $data['id_validasi'] !== '' ? (int) $data['id_validasi'] : null,
            ':id_user'              => (int) ($data['id_user'] ?? 1),
            ':keterangan'           => $data['keterangan'] ?? '',
            ':kas_masuk'            => $masuk,
            ':kas_keluar'           => $keluar,
            ':biaya_admin'          => $admin,
            ':nominal_bersih'       => $bersih
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool {
        $masuk = (float) ($data['kas_masuk'] ?? 0);
        $keluar = (float) ($data['kas_keluar'] ?? 0);
        $persen = $this->findBebanPersen((int) $data['id_metode_pembayaran']);
        $admin = round($masuk * ($persen / 100), 2);
        $bersih = round($masuk - $admin - $keluar, 2);

        $sql = "UPDATE kas_transaksi
                SET tanggal = :tanggal, waktu = :waktu, id_kategori_kas = :id_kategori_kas,
                    id_metode_pembayaran = :id_metode_pembayaran, keterangan = :keterangan,
                    kas_masuk = :kas_masuk, kas_keluar = :kas_keluar,
                    biaya_admin = :biaya_admin, nominal_bersih = :nominal_bersih
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'                   => $id,
            ':tanggal'              => $data['tanggal'],
            ':waktu'                => $data['waktu'] ?? date('H:i:s'),
            ':id_kategori_kas'      => (int) $data['id_kategori_kas'],
            ':id_metode_pembayaran' => (int) $data['id_metode_pembayaran'],
            ':keterangan'           => $data['keterangan'] ?? '',
            ':kas_masuk'            => $masuk,
            ':kas_keluar'           => $keluar,
            ':biaya_admin'          => $admin,
            ':nominal_bersih'       => $bersih
        ]);
    }

    private function findBebanPersen(int $idMetode): float {
        $stmt = $this->db->prepare("SELECT beban_persen FROM metode_pembayaran WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $idMetode]);
        $val = $stmt->fetchColumn();
        return $val !== false ? (float) $val : 0.0;
    }
}
