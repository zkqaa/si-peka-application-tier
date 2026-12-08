<?php
namespace App\Service;

use App\Dao\ValidasiPembayaranDao;
use InvalidArgumentException;

class ValidasiPembayaranService extends BaseService {
    private const ALLOWED_STATUS = ['PENDING', 'TERVALIDASI', 'DITOLAK'];

    public function __construct() {
        $this->dao = new ValidasiPembayaranDao();
    }

    public function getAll(int $limit = 500, int $offset = 0): array {
        return $this->dao->findAllDetailed($limit, $offset);
    }

    public function getDetailedById(int $id): ?array {
        return $this->dao->findByIdDetailed($id);
    }

    private function normalizeStatus(string $status): string {
        $normalized = strtoupper(trim($status));
        if ($normalized === '' || $normalized === 'MENUNGGU') {
            $normalized = 'PENDING';
        }
        if (!in_array($normalized, self::ALLOWED_STATUS, true)) {
            throw new InvalidArgumentException('Status validasi harus PENDING, TERVALIDASI, atau DITOLAK');
        }
        return $normalized;
    }

    public function create(array $data): int {
        $status = $this->normalizeStatus((string) ($data['status_validasi'] ?? 'PENDING'));
        $data['status_validasi'] = $status;

        $this->dao->beginTransaction();
        try {
            $id = $this->dao->insert($data);
            if ($status === 'TERVALIDASI') {
                $this->dao->setTimStatusBayar((int) $data['id_tim'], 'LUNAS');
            }
            $this->dao->commit();
        } catch (\Throwable $e) {
            $this->dao->rollBack();
            throw $e;
        }

        $this->broadcastRealtime('VALIDASI_UPDATED', ['id' => $id, 'status' => $status]);
        return $id;
    }

    public function verifikasi(int $id, string $status, ?int $idValidator = null): bool {
        $row = $this->dao->findById($id);
        if (!$row) {
            return false;
        }

        $status = $this->normalizeStatus($status);
        $validatorToSave = $idValidator ?? ($row['id_user_validator'] !== null ? (int) $row['id_user_validator'] : null);
        $this->dao->beginTransaction();
        try {
            $ok = $this->dao->updateStatusValidasi($id, $status, $validatorToSave);
            if ($ok && $status === 'TERVALIDASI') {
                $this->dao->setTimStatusBayar((int) $row['id_tim'], 'LUNAS');
            }
            $this->dao->commit();
        } catch (\Throwable $e) {
            $this->dao->rollBack();
            throw $e;
        }

        $this->broadcastRealtime('VALIDASI_UPDATED', ['id' => $id, 'status' => $status]);
        return $ok;
    }
}
