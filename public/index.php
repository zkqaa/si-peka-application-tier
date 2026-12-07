<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use App\Core\Router;
use App\Core\Response;
use App\Controller\AuthController;
use App\Controller\RoleController;
use App\Controller\UserController;
use App\Controller\CabangGameController;
use App\Controller\TimController;
use App\Controller\PemainController;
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

// Modul Master Data & User (PIC: Nana)
$role = new RoleController();
$router->add('GET',    '/api/role',      [$role, 'index']);
$router->add('POST',   '/api/role',      [$role, 'store']);
$router->add('PUT',    '/api/role/{id}', [$role, 'update']);
$router->add('DELETE', '/api/role/{id}', [$role, 'destroy']);

$user = new UserController();
$router->add('GET',    '/api/user',      [$user, 'index']);
$router->add('POST',   '/api/user',      [$user, 'store']);
$router->add('PUT',    '/api/user/{id}', [$user, 'update']);
$router->add('DELETE', '/api/user/{id}', [$user, 'destroy']);

$cabangGame = new CabangGameController();
$router->add('GET',    '/api/cabang-game',      [$cabangGame, 'index']);
$router->add('POST',   '/api/cabang-game',      [$cabangGame, 'store']);
$router->add('PUT',    '/api/cabang-game/{id}', [$cabangGame, 'update']);
$router->add('DELETE', '/api/cabang-game/{id}', [$cabangGame, 'destroy']);

$tim = new TimController();
$router->add('GET',    '/api/tim',      [$tim, 'index']);
$router->add('POST',   '/api/tim',      [$tim, 'store']);
$router->add('PUT',    '/api/tim/{id}', [$tim, 'update']);
$router->add('DELETE', '/api/tim/{id}', [$tim, 'destroy']);

$pemain = new PemainController();
$router->add('GET',    '/api/pemain',      [$pemain, 'index']);
$router->add('POST',   '/api/pemain',      [$pemain, 'store']);
$router->add('PUT',    '/api/pemain/{id}', [$pemain, 'update']);
$router->add('DELETE', '/api/pemain/{id}', [$pemain, 'destroy']);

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