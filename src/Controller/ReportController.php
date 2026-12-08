<?php
namespace App\Controller;

use App\Core\Auth;
use App\Core\Response;
use App\Service\ReportService;

class ReportController {
    private ReportService $service;

    public function __construct() {
        $this->service = new ReportService();
    }

    public function arusKas(): void {
        Auth::requireKasAccess();
        $awal = $_GET['awal'] ?? null;
        $akhir = $_GET['akhir'] ?? null;
        $jenis = $_GET['jenis'] ?? null;
        Response::json(true, 'Laporan arus kas berhasil dimuat', $this->service->getArusKas($awal, $akhir, $jenis));
    }

    public function kompetisi(): void {
        Response::json(true, 'Laporan kompetisi berhasil dimuat', $this->service->getKompetisi());
    }
}
