<?php
namespace App\Service;

use App\Dao\UserDao;

class UserService extends BaseService {
    public function __construct() {
        $this->dao = new UserDao();
    }

    public function create(array $data): int {
        $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        return $this->dao->insert($data);
    }

    public function update(int $id, array $data): bool {
        if (isset($data['password']) && trim($data['password']) !== '') {
            $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        } else {
            unset($data['password']);
        }
        return $this->dao->update($id, $data);
    }
}
