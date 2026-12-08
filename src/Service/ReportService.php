<?php
namespace App\Service;

use App\Dao\KasTransaksiDao;
use App\Dao\KlasemenDao;
use App\Dao\PertandinganDao;

class ReportService {
    private KasTransaksiDao $kasDao;
    private KlasemenDao $klasemenDao;
    private PertandinganDao $pertandinganDao;

    public function __construct() {
        $this->kasDao = new KasTransaksiDao();
        $this->klasemenDao = new KlasemenDao();
        $this->pertandinganDao = new PertandinganDao();
    }

    public function getArusKas(?string $awal = null, ?string $akhir = null, ?string $jenis = null): array {
        $rows = $this->kasDao->findAllDetailed($awal, $akhir, $jenis);
        $totalMasuk = 0.0;
        $totalAdmin = 0.0;
        $totalKeluar = 0.0;
        $saldoBersih = 0.0;

        foreach ($rows as $r) {
            $totalMasuk += (float) $r['kas_masuk'];
            $totalAdmin += (float) $r['biaya_admin'];
            $totalKeluar += (float) $r['kas_keluar'];
            $saldoBersih += (float) $r['nominal_bersih'];
        }

        return [
            'summary' => [
                'total_masuk'  => round($totalMasuk, 2),
                'total_admin'  => round($totalAdmin, 2),
                'total_keluar' => round($totalKeluar, 2),
                'saldo_bersih' => round($saldoBersih, 2),
            ],
            'items' => $rows,
        ];
    }

    public function getKompetisi(): array {
        return [
            'klasemen'     => $this->klasemenDao->findAllDetailed(),
            'pertandingan' => $this->pertandinganDao->findAllDetailed(),
        ];
    }
}
