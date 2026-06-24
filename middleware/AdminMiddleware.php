<?php

class AdminMiddleware
{
    public static function handle()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['id_user'])) {
            header('Location: index.php?action=login');
            exit;
        }

        if ($_SESSION['role'] !== 'admin') {
            http_response_code(403);

            die('403 Forbidden');
        }
    }
}