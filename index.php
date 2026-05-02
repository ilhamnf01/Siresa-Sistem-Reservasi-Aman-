<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/core/Controller.php';
require_once __DIR__ . '/models/UserModel.php';
require_once __DIR__ . '/models/AssetModel.php';
require_once __DIR__ . '/models/ReservationModel.php';
require_once __DIR__ . '/models/MonitorModel.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/BookingController.php';

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
$uri = '/' . trim(str_replace($base, '', $path), '/');
if ($uri === '/') {
    $uri = '/login';
}

$auth = new AuthController();
$booking = new BookingController();

switch ($uri) {
    case '/login':
        $auth->login();
        break;
    case '/logout':
        $auth->logout();
        break;
    case '/dashboard':
        $booking->dashboard();
        break;
    case '/availability':
        $booking->checkAvailability();
        break;
    case '/reserve':
        $booking->reserve();
        break;
    case '/history':
        $booking->history();
        break;
    case '/profile':
        $booking->profile();
        break;
    case '/auditor':
        $booking->auditorDashboard();
        break;
    case '/approve':
        $booking->approve();
        break;
    case '/cancel':
        $booking->cancel();
        break;
    case '/cancel-booking':
        $booking->cancelBooking();
        break;
    default:
        header('HTTP/1.0 404 Not Found');
        echo '404 Not Found';
        break;
}
