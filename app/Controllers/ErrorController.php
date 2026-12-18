<?php

namespace App\Controllers;

use App\Core\Controller;

class ErrorController extends Controller
{
    /**
     * Affiche la page d'erreur 404
     */
    public function notFound()
    {
        $this->render('errors/404', [
            'title' => 'Page introuvable'
        ]);
    }
}