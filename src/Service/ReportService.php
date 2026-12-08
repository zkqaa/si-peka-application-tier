<?php
namespace App\Service;

use App\Dao\ReportDao;

class ReportService extends BaseService {
    public function __construct() {
        $this->dao = new ReportDao();
    }

    public function getArusKas(
        int $limit = 100,
        int $offset = 0,
        ?string $tanggalAwal = null,
        ?string $tanggalAkhir = null
    ): array {
        $ringkasan = $this->dao->getArusKasSummary($tanggalAwal, $tanggalAkhir);
        $perKategori = $this->dao->getArusKasPerKategori($tanggalAwal, $tanggalAkhir);
        $transaksi = $this->dao->getArusKasTransaksi($limit, $offset, $tanggalAwal, $tanggalAkhir);

        return [
            'ringkasan'    => $ringkasan,
            'per_kategori' => $perKategori,
            'pagination'   => [
                'limit'  => $limit,
                'offset' => $offset,
                'total'  => $ringkasan['total_transaksi'],
            ],
            'transaksi'    => $transaksi,
        ];
    }

    public function getKompetisi(): array {
        return [
            'ringkasan'       => $this->dao->getKompetisiSummary(),
            'turnamen'        => $this->dao->getTurnamenStats(),
            'per_cabang_game' => $this->dao->getCabangGameStats(),
        ];
    }
}
