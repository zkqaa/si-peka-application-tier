<?php
namespace App\Dao;

class ValidasiPembayaranDao extends BaseDao {
    protected string $table = 'validasi_pembayaran';

    public function findAllDetailed(): array {
        $sql = "SELECT vp.*, t.nama_tim, mp.keterangan AS metode_bayar, u.nama AS validator
                FROM validasi_pembayaran vp
                JOIN tim t ON vp.id_tim = t.id
                JOIN metode_pembayaran mp ON vp.id_metode_pembayaran = mp.id
                LEFT JOIN user u ON vp.id_user_validator = u.id
                ORDER BY vp.id DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function insert(array $data): int {
        $sql = "INSERT INTO validasi_pembayaran 
                (no_pembayaran, id_tim, id_metode_pembayaran, tanggal_bayar, nominal, status_validasi, id_user_validator)
                VALUES (:no_pembayaran, :id_tim, :id_metode_pembayaran, :tanggal_bayar, :nominal, :status_validasi, :id_user_validator)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':no_pembayaran'        => $data['no_pembayaran'],
            ':id_tim'               => $data['id_tim'],
            ':id_metode_pembayaran' => $data['id_metode_pembayaran'],
            ':tanggal_bayar'        => $data['tanggal_bayar'],
            ':nominal'              => $data['nominal'],
            ':status_validasi'      => $data['status_validasi'] ?? 'MENUNGGU',
            ':id_user_validator'    => $data['id_user_validator'] ?? null
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function updateStatusValidasi(int $id, string $status, int $idValidator): bool {
        $sql = "UPDATE validasi_pembayaran 
                SET status_validasi = :status, id_user_validator = :validator 
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'        => $id,
            ':status'    => $status,
            ':validator' => $idValidator
        ]);
    }

    public function setTimStatusBayar(int $idTim, string $statusBayar): bool {
        $stmt = $this->db->prepare("UPDATE tim SET status_bayar = :status WHERE id = :id_tim");
        return $stmt->execute([':status' => $statusBayar, ':id_tim' => $idTim]);
    }
}