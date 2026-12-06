<?php
namespace App\Service;

use App\Dao\KasTransaksiDao;

class KasTransaksiService extends BaseService {
    public function __construct() {
        $this->dao = new KasTransaksiDao();
    }

    public function getAll(): array {
        return $this->dao->findAllDetailed();
    }

    public function create(array $data): int {
        $id = $this->dao->insert($data);
        $this->broadcastRealtime('KAS_UPDATED', ['action' => 'CREATE', 'id' => $id]);
        return $id;
    }

    public function update(int $id, array $data): bool {
        $ok = $this->dao->update($id, $data);
        if ($ok) {
            $this->broadcastRealtime('KAS_UPDATED', ['action' => 'UPDATE', 'id' => $id]);
        }
        return $ok;
    }

    public function delete(int $id): bool {
        $ok = $this->dao->delete($id);
        if ($ok) {
            $this->broadcastRealtime('KAS_UPDATED', ['action' => 'DELETE', 'id' => $id]);
        }
        return $ok;
    }
}