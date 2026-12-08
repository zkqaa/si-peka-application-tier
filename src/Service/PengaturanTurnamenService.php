<?php
namespace App\Service;

use App\Dao\PengaturanTurnamenDao;

class PengaturanTurnamenService extends BaseService {
    public function __construct() {
        $this->dao = new PengaturanTurnamenDao();
    }

    public function getAll(): array {
        return $this->dao->findAllDetailed();
    }

    public function create(array $data): int {
        $id = $this->dao->insert($data);
        $this->broadcastRealtime('PENGATURAN_UPDATED', ['action' => 'CREATE', 'id' => $id]);
        return $id;
    }

    public function update(int $id, array $data): bool {
        if (!$this->dao->findById($id)) {
            return false;
        }
        $ok = $this->dao->update($id, $data);
        if ($ok) {
            $this->broadcastRealtime('PENGATURAN_UPDATED', ['action' => 'UPDATE', 'id' => $id]);
        }
        return $ok;
    }

    public function delete(int $id): bool {
        if (!$this->dao->findById($id)) {
            return false;
        }
        $ok = $this->dao->delete($id);
        if ($ok) {
            $this->broadcastRealtime('PENGATURAN_UPDATED', ['action' => 'DELETE', 'id' => $id]);
        }
        return $ok;
    }
}
