<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

class AuthController extends Controller
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }
    /**
     * Affiche le formulaire de connexion
     */
    public function login()
    {
        $this->render('auth/login', [
            'title' => 'Connexion'
        ]);
    }
    /**
     * Traite le formulaire de connexion
     */
    public function processLogin()
    {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        $user = $this->userModel->authenticate($username, $password);

        if ($user) {
            session_regenerate_id(true);

            $_SESSION['user'] = [
                'id' => $user['id'],
                'username' => $user['username']
            ];

            header('Location: /index.php?uri=contacts');
            exit;
        }

        $this->render('auth/login', [
            'title' => 'Connexion',
            'error' => 'Nom d’utilisateur ou mot de passe incorrect.'
        ]);
    }
    /**
     * Déconnecte l'utilisateur
     */
    public function logout()
    {
        session_destroy();

        header('Location: /index.php?uri=auth/login');
        exit;
    }
}
