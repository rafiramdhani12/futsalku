<?php
date_default_timezone_set('Asia/Jakarta');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

// 2. Karena index.php sudah di ROOT, panggil file langsung sesuai nama foldernya
require_once 'config/db.php';

// Controllers
require_once 'controllers/AuthController.php';
require_once 'controllers/UserController.php';
require_once 'controllers/LapanganController.php';
require_once 'controllers/BookingController.php';
require_once 'controllers/PembayaranController.php';

// Middleware
require_once 'middleware/AuthMiddleware.php';
require_once 'middleware/AdminMiddleware.php';
require_once 'middleware/GuestMiddleware.php';

$action = $_GET['action'] ?? 'login';

switch ($action) {

    /*
    |--------------------------------------------------------------------------
    | AUTH
    |--------------------------------------------------------------------------
    */

    case 'login':

        GuestMiddleware::handle();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $controller = new AuthController($pdo);
            $controller->login();

        } else {

            require 'views/pages/login.php';

        }

        break;

    case 'register':

        GuestMiddleware::handle();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $controller = new AuthController($pdo);
            $controller->register();

        } else {

            require 'views/pages/register.php';

        }

        break;

    case 'logout':

        AuthMiddleware::handle();

        $controller = new AuthController($pdo);
        $controller->logout();

        break;

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    case 'dashboard':

        AuthMiddleware::handle();

        // Jika admin, minta controller buat nyiapin data ringkasan bisnis secara dinamis
        if ($_SESSION['role'] === 'admin') {
            $controller = new BookingController($pdo);
            $dataDashboard = $controller->index();

            // Ekstrak array ringkasan data ke variabel mandiri biar dibaca di views
            $totalBooking  = $dataDashboard['ringkasan']['total_booking'] ?? 0;
            $pendingBayar  = $dataDashboard['ringkasan']['pending_bayar'] ?? 0;
            $totalLapangan = $dataDashboard['ringkasan']['total_lapangan'] ?? 0;
            $pendapatan    = $dataDashboard['ringkasan']['pendapatan'] ?? 0;
        }

        require 'views/pages/dashboard.php';

        break;

    /*
    |--------------------------------------------------------------------------
    | USER & PEGAWAI
    |--------------------------------------------------------------------------
    */

    case 'users':

        AdminMiddleware::handle();

        $controller = new UserController($pdo);

        // KUNCI BARU: $users sekarang isinya array multidimensi berisi ['pelanggan'] dan ['pegawai']
        $users = $controller->index();

        require 'views/pages/users/index.php';

        break;

    case 'user-delete':

        AdminMiddleware::handle();

        $controller = new UserController($pdo);
        $controller->delete();

        header('Location: index.php?action=users');

        break;
    
    case 'user-edit':

        AdminMiddleware::handle();

        $controller = new UserController($pdo);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->update();
        }

        $userDetail = $controller->show((int)($_GET['id'] ?? 0));

        require 'views/pages/users/edit.php';

        break;

    // --- TAMBAHKAN CASE BARU INI ---
    case 'pegawai-create':

        AdminMiddleware::handle();

        $controller = new UserController($pdo);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Panggil method storePegawai() yang udah kita buat di UserController sebelumnya
            $controller->storePegawai();
        } else {
            // Tampilkan form halaman tambah pegawai
            require 'views/pages/users/pegawai_create.php';
        }

        break;

    /*
    |--------------------------------------------------------------------------
    | LAPANGAN
    |--------------------------------------------------------------------------
    */

    case 'lapangan':

        // AuthMiddleware::handle();

        $controller = new LapanganController($pdo);

        $lapangan = $controller->index();

        require 'views/pages/lapangan/index.php';

        break;

    case 'lapangan-create':

        AdminMiddleware::handle();

        $controller = new LapanganController($pdo);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $controller->store();

            header('Location: index.php?action=lapangan');
            exit;
        }

        require 'views/pages/lapangan/create.php';

        break;

    case 'lapangan-edit':

        AdminMiddleware::handle();

        $controller = new LapanganController($pdo);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $controller->update();

            header('Location: index.php?action=lapangan');
            exit;
        }

        $lapanganDetail = $controller->show(
            (int) ($_GET['id'] ?? 0)
        );

        require 'views/pages/lapangan/edit.php';

        break;

    case 'lapangan-delete':

        AdminMiddleware::handle();

        $controller = new LapanganController($pdo);

        $controller->delete();

        header('Location: index.php?action=lapangan');

        break;

    /*
    |--------------------------------------------------------------------------
    | BOOKING
    |--------------------------------------------------------------------------
    */

    case 'booking':

        AuthMiddleware::handle();

        $controller = new BookingController($pdo);

        if ($_SESSION['role'] === 'admin') {
            // KUNCI PENYESUAIAN: Ambil index ['bookings']-nya saja karena halaman ini cuma butuh data tabel
            $result = $controller->index();
            $bookings = $result['bookings'];
        } else {
            $bookings = $controller->userBookings(
                $_SESSION['id_user']
            );
        }

        require 'views/pages/booking/index.php';

        break;

   case 'booking-create':
    AuthMiddleware::handle(); 

    $controller = new BookingController($pdo);
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $controller->store();
        header('Location: index.php?action=booking');
        exit;
    } else {
        $controller->create();
    }
    break;

    case 'booking-approve':

        AdminMiddleware::handle();

        $controller = new BookingController($pdo);

        $controller->approve(
            (int) $_GET['id']
        );

        header('Location: index.php?action=booking');

        break;

    case 'booking-finish':

        AdminMiddleware::handle();

        $controller = new BookingController($pdo);

        $controller->finish(
            (int) $_GET['id']
        );


        $_SESSION['success'] = "Status booking berhasil diselesaikan!";

        header('Location: index.php?action=booking');
        exit; 

        break;

    case 'booking-cancel':

        AdminMiddleware::handle();

        $controller = new BookingController($pdo);

        $controller->cancel(
            (int) $_GET['id']
        );

        
        $_SESSION['success'] = "Booking telah berhasil dibatalkan!";

        header('Location: index.php?action=booking');
        exit; 

        break;
    /*
    |--------------------------------------------------------------------------
    | PEMBAYARAN
    |--------------------------------------------------------------------------
    */

    case 'pembayaran':

        AuthMiddleware::handle();

        $controller = new PembayaranController($pdo);

        if ($_SESSION['role'] === 'admin') {

            $payments = $controller->index();

        } else {

            $payments = $controller->userPayments(
                $_SESSION['id_user']
            );

        }

        require 'views/pages/pembayaran/index.php';

        break;

    case 'pembayaran-create':

        AuthMiddleware::handle();

        $controller = new PembayaranController($pdo);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $controller->store();

            header('Location: index.php?action=pembayaran');
            exit;
        } else {
            $controller->create();
        }

        require 'views/pages/pembayaran/create.php';

        break;

    case 'pembayaran-approve':

        AdminMiddleware::handle();

        $controller = new PembayaranController($pdo);

        $controller->approve(
            (int) $_GET['id']
        );

        header('Location: index.php?action=pembayaran');

        break;

    case 'pembayaran-reject':

        AdminMiddleware::handle();

        $controller = new PembayaranController($pdo);

        $controller->reject(
            (int) $_GET['id']
        );

        header('Location: index.php?action=pembayaran');

        break;

    /*
    |--------------------------------------------------------------------------
    | 404
    |--------------------------------------------------------------------------
    */

    default:

        http_response_code(404);

        require 'views/errors/404.php';

        break;
}