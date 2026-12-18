<?php

namespace App\Core;

class AuthMiddleware
{
    /**
     * Vérifie si l'utilisateur est connecté
     */
    public static function handle()
    {
        if (!isset($_SESSION['user'])) {
            header('Location: /index.php?uri=auth/login');
            exit;
        }
    }
}
