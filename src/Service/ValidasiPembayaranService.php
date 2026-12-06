<?php
namespace App\Service;

use App\Dao\ValidasiPembayaranDao;

class ValidasiPembayaranService extends BaseService {
    public function __construct() {
        $this->dao = new ValidasiPembayaranDao();
    }

    public function getAll(): array {
        return $this->dao->findAllDetailed();
    }

    public function create(array $data): int {
        $id = $this->dao->insert($data);
        if (($data['status_validasi'] ?? '') === 'TERVALIDASI') {
            $this->dao->setTimStatusBayar((int) $data['id_tim'], 'LUNAS');
        }
        $this->broadcastRealtime('VALIDASI_UPDATED', ['id' => $id]);
        return $id;
    }

    public function verifikasi(int $id, string $status, int $idValidator): bool {
        $row = $this->dao->findById($id);
        if (!$row) {
            return false;
        }
        $status = strtoupper($status);
        $ok = $this->dao->updateStatusValidasi($id, $status, $idValidator);
        if ($ok && $status === 'TERVALIDASI') {
            $this->dao->setTimStatusBayar((int) $row['id_tim'], 'LUNAS');
        }
        $this->broadcastRealtime('VALIDASI_UPDATED', ['id' => $id, 'status' => $status]);
        return $ok;
    }
}