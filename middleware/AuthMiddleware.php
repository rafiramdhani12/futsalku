<?php

class AuthMiddleware {
    // Fungsi untuk ngeblok halaman kalau belum login
    public static function handle() {
        if (!isset($_SESSION['id_user'])) {
            $_SESSION['error'] = "Silakan login terlebih dahulu.";
            header('Location: index.php?action=login');
            exit;
        }
    }

    // --- TAMBAHKAN FUNGSI INI ---
    public static function isLoggedIn() {
        return isset($_SESSION['id_user']);
    }
}