<?php

namespace App\Controllers;

use App\Models\AdminModel;

/**
 * Contrôleur pour l'authentification
 * Gère la connexion et la déconnexion des administrateurs
 */
class Auth extends BaseController
{
    /**
     * Afficher la page de connexion
     */
    public function login()
    {
        // Si l'utilisateur est déjà connecté, rediriger vers le dashboard
        if (session()->get('admin_connecte')) {
            return redirect()->to('/admin/dashboard');
        }
        
        $data = [
            'titre' => 'Connexion Administrateur'
        ];
        
        return view('auth/login', $data);
    }
    
    /**
     * Traiter la connexion
     */
    public function connexion()
    {
        // Récupérer les données du formulaire
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        
        // Validation
        if (empty($username) || empty($password)) {
            return redirect()->back()
                ->with('error', 'Veuillez remplir tous les champs.')
                ->withInput();
        }
        
        // Vérifier les identifiants
        $adminModel = new AdminModel();
        $admin = $adminModel->verifierConnexion($username, $password);
        
        if ($admin) {
            // Connexion réussie
            // Enregistrer les informations dans la session
            session()->set([
                'admin_connecte' => true,
                'admin_id' => $admin['id'],
                'admin_username' => $admin['username'],
                'admin_nom' => $admin['nom'],
                'admin_prenom' => $admin['prenom']
            ]);
            
            // Rediriger vers le dashboard
            return redirect()->to('/admin/dashboard')
                ->with('success', 'Bienvenue ' . $admin['prenom'] . ' !');
        } else {
            // Connexion échouée
            return redirect()->back()
                ->with('error', 'Identifiants incorrects.')
                ->withInput();
        }
    }
    
    /**
     * Déconnexion
     */
    public function logout()
    {
        // Détruire la session
        session()->destroy();
        
        // Rediriger vers la page d'accueil
        return redirect()->to('/')
            ->with('success', 'Vous êtes maintenant déconnecté.');
    }
}