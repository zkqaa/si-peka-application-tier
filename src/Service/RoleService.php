<?php
namespace App\Service;

use App\Dao\RoleDao;

class RoleService extends BaseService {
    public function __construct() {
        $this->dao = new RoleDao();
    }

    public function create(array $data): int {
        return $this->dao->insert($data);
    }

    public function update(int $id, array $data): bool {
        return $this->dao->update($id, $data);
    }
}
