<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Filtre pour protéger les routes admin
 * Vérifie si l'utilisateur est connecté
 */
class AuthFilter implements FilterInterface
{
    /**
     * Vérifier avant d'accéder à la route
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        // Vérifier si l'utilisateur est connecté
        if (!session()->get('admin_connecte')) {
            // Non connecté, rediriger vers la page de connexion
            return redirect()->to('/auth/login')
                ->with('error', 'Vous devez être connecté pour accéder à cette page.');
        }
        
        // Connecté, laisser passer
        return null;
    }
    
    /**
     * Après avoir accédé à la route
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Rien à faire après
    }
}