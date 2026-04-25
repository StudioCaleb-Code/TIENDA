<?php
namespace App\Core;

class Controller
{
    public function middleware()
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        // Si no existe la sesión del usuario, lo mandamos al login
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        // Prevenir el almacenamiento en caché para que al dar "Atrás" pida login
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Cache-Control: post-check=0, pre-check=0", false);
        header("Pragma: no-cache");
    }
}