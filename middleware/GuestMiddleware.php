<?php

class GuestMiddleware
{
    public static function handle()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (isset($_SESSION['id_user'])) {

            if ($_SESSION['role'] === 'admin') {
                header('Location: index.php?action=admin-dashboard');
            } else {
                header('Location: index.php?action=dashboard');
            }

            exit;
        }
    }
}