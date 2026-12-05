<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Doctor.php';
require_once __DIR__ . '/../models/Appointment.php';
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/AppointmentController.php';
require_once __DIR__ . '/../controllers/PageController.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'home';
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($page === 'login') {
        AuthController::login();
    } elseif ($page === 'register') {
        AuthController::register();
    } elseif ($page === 'logout') {
        AuthController::logout();
    } elseif ($page === 'appointments') {
        if ($action === 'store') {
            AppointmentController::store();
        } elseif ($action === 'update') {
            AppointmentController::update();
        } elseif ($action === 'destroy') {
            AppointmentController::destroy();
        }
    }
}

switch ($page) {
    case 'home':
        PageController::home();
        break;
    case 'login':
        AuthController::showLogin();
        break;
    case 'register':
        AuthController::showRegister();
        break;
    case 'logout':
        AuthController::logout();
        break;
    case 'dashboard':
        PageController::dashboard();
        break;
    case 'appointments':
        if ($action === 'add') {
            AppointmentController::create();
        } elseif ($action === 'edit') {
            AppointmentController::edit();
        } elseif ($action === 'delete') {
            AppointmentController::delete();
        } else {
            AppointmentController::index();
        }
        break;
    default:
        PageController::notFound();
}
