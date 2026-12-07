<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use App\Core\Router;
use App\Core\Response;
use App\Controller\AuthController;
use App\Controller\PengaturanTurnamenController;
use App\Controller\FaseKompetisiController;
use App\Controller\PertandinganController;
use App\Controller\KlasemenController;
use App\Controller\MetodePembayaranController;
use App\Controller\KategoriKasController;
use App\Controller\ValidasiPembayaranController;
use App\Controller\KasTransaksiController;

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->safeLoad();

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Akses-Kas');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$router = new Router();

// Health check
$router->add('GET', '/api/ping', function () {
    Response::json(true, 'SI-PEKA Application Tier Aktif', [
        'service'   => 'si-peka-application-tier',
        'timestamp' => date('Y-m-d H:i:s')
    ]);
});

// Auth
$auth = new AuthController();
$router->add('POST', '/api/auth/login', [$auth, 'login']);

// Modul Kompetisi & Pengaturan (PIC: Alexander)
$pengaturan = new PengaturanTurnamenController();
$router->add('GET',    '/api/pengaturan',      [$pengaturan, 'index']);
$router->add('GET',    '/api/pengaturan/{id}', [$pengaturan, 'show']);
$router->add('POST',   '/api/pengaturan',      [$pengaturan, 'store']);
$router->add('PUT',    '/api/pengaturan/{id}', [$pengaturan, 'update']);
$router->add('DELETE', '/api/pengaturan/{id}', [$pengaturan, 'destroy']);

$fase = new FaseKompetisiController();
$router->add('GET',    '/api/fase',      [$fase, 'index']);
$router->add('GET',    '/api/fase/{id}', [$fase, 'show']);
$router->add('POST',   '/api/fase',      [$fase, 'store']);
$router->add('PUT',    '/api/fase/{id}', [$fase, 'update']);
$router->add('DELETE', '/api/fase/{id}', [$fase, 'destroy']);

$pertandingan = new PertandinganController();
$router->add('GET',    '/api/pertandingan',      [$pertandingan, 'index']);
$router->add('GET',    '/api/pertandingan/{id}', [$pertandingan, 'show']);
$router->add('POST',   '/api/pertandingan',      [$pertandingan, 'store']);
$router->add('PUT',    '/api/pertandingan/{id}', [$pertandingan, 'update']);
$router->add('DELETE', '/api/pertandingan/{id}', [$pertandingan, 'destroy']);

$klasemen = new KlasemenController();
$router->add('GET',    '/api/klasemen',      [$klasemen, 'index']);
$router->add('GET',    '/api/klasemen/{id}', [$klasemen, 'show']);
$router->add('POST',   '/api/klasemen',      [$klasemen, 'store']);
$router->add('PUT',    '/api/klasemen/{id}', [$klasemen, 'update']);
$router->add('DELETE', '/api/klasemen/{id}', [$klasemen, 'destroy']);

// Modul Transaksi & Kas (PIC: Azka)
$metode = new MetodePembayaranController();
$router->add('GET',    '/api/metode-pembayaran',      [$metode, 'index']);
$router->add('POST',   '/api/metode-pembayaran',      [$metode, 'store']);
$router->add('PUT',    '/api/metode-pembayaran/{id}', [$metode, 'update']);
$router->add('DELETE', '/api/metode-pembayaran/{id}', [$metode, 'destroy']);

$kategori = new KategoriKasController();
$router->add('GET',    '/api/kategori-kas',      [$kategori, 'index']);
$router->add('POST',   '/api/kategori-kas',      [$kategori, 'store']);
$router->add('PUT',    '/api/kategori-kas/{id}', [$kategori, 'update']);
$router->add('DELETE', '/api/kategori-kas/{id}', [$kategori, 'destroy']);

$validasi = new ValidasiPembayaranController();
$router->add('GET',    '/api/validasi-pembayaran',      [$validasi, 'index']);
$router->add('POST',   '/api/validasi-pembayaran',      [$validasi, 'store']);
$router->add('PUT',    '/api/validasi-pembayaran/{id}', [$validasi, 'update']);
$router->add('DELETE', '/api/validasi-pembayaran/{id}', [$validasi, 'destroy']);

$kas = new KasTransaksiController();
$router->add('GET',    '/api/kas',      [$kas, 'index']);
$router->add('POST',   '/api/kas',      [$kas, 'store']);
$router->add('PUT',    '/api/kas/{id}', [$kas, 'update']);
$router->add('DELETE', '/api/kas/{id}', [$kas, 'destroy']);

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);