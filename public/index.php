<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use App\Core\Router;
use App\Core\Response;
use App\Controller\AuthController;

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

// Endpoint kesehatan server (wajib untuk bukti Tahap 5)
$router->add('GET', '/api/ping', function () {
    Response::json(true, 'SI-PEKA Application Tier Aktif', [
        'service'   => 'si-peka-application-tier',
        'timestamp' => date('Y-m-d H:i:s')
    ]);
});

// Endpoint Login
$authController = new AuthController();
$router->add('POST', '/api/auth/login', [$authController, 'login']);

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);