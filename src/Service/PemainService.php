<?php
namespace App\Service;

use App\Dao\PemainDao;

class PemainService extends BaseService {
    public function __construct() {
        $this->dao = new PemainDao();
    }

    public function getAll(): array {
        return $this->dao->findAllDetailed();
    }

    public function create(array $data): int {
        return $this->dao->insert($data);
    }

    public function update(int $id, array $data): bool {
        return $this->dao->update($id, $data);
    }
}
