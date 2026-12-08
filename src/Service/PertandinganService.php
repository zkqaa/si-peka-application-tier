<?php
namespace App\Service;

use App\Dao\PertandinganDao;

class PertandinganService extends BaseService {
    public function __construct() {
        $this->dao = new PertandinganDao();
    }

    public function getAll(): array {
        return $this->dao->findAllDetailed();
    }

    public function create(array $data): int {
        $data = $this->resolvePemenang($data);
        $id = $this->dao->insert($data);
        $this->broadcastRealtime('PERTANDINGAN_UPDATED', ['action' => 'CREATE', 'id' => $id]);
        return $id;
    }

    public function update(int $id, array $data): bool {
        if (!$this->dao->findById($id)) {
            return false;
        }
        $data = $this->resolvePemenang($data);
        $ok = $this->dao->update($id, $data);
        if ($ok) {
            $this->broadcastRealtime('PERTANDINGAN_UPDATED', [
                'action'       => 'UPDATE',
                'id'           => $id,
                'status_match' => strtoupper($data['status_match'] ?? 'TERJADWAL')
            ]);
        }
        return $ok;
    }

    public function delete(int $id): bool {
        if (!$this->dao->findById($id)) {
            return false;
        }
        $ok = $this->dao->delete($id);
        if ($ok) {
            $this->broadcastRealtime('PERTANDINGAN_UPDATED', ['action' => 'DELETE', 'id' => $id]);
        }
        return $ok;
    }

    private function resolvePemenang(array $data): array {
        $status = strtoupper($data['status_match'] ?? 'TERJADWAL');
        if ($status !== 'SELESAI') {
            $data['id_pemenang'] = null;
            return $data;
        }
        if (empty($data['id_pemenang'])) {
            $skorA = (int) ($data['skor_a'] ?? 0);
            $skorB = (int) ($data['skor_b'] ?? 0);
            if ($skorA > $skorB) {
                $data['id_pemenang'] = (int) $data['id_tim_a'];
            } elseif ($skorB > $skorA) {
                $data['id_pemenang'] = (int) $data['id_tim_b'];
            } else {
                $data['id_pemenang'] = null;
            }
        }
        return $data;
    }
}
