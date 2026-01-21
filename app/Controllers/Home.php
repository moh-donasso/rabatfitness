<?php

namespace App\Controllers;

use App\Models\HoraireModel;
use App\Models\MachineModel;
use App\Models\MembreModel;

/**
 * Contrôleur de la page d'accueil publique
 * Page vitrine pour présenter la salle de sport aux visiteurs
 */
class Home extends BaseController
{
    public function index(): string
    {
        // Récupérer les données pour la page d'accueil
        
        $horaireModel = new HoraireModel();
        $machineModel = new MachineModel();
        $membreModel = new MembreModel();
        
        // 1. Horaires de la semaine (triés du Lundi au Dimanche)
        $horaires = $horaireModel->getHorairesOrdonnes();
        
        // 2. Quelques machines à afficher (6 machines aléatoires)
        $machines = $machineModel->where('disponible', 1)
                                 ->orderBy('RAND()')
                                 ->limit(6)
                                 ->findAll();
        
        // 3. Statistiques générales
        $totalMembres = $membreModel->countAll();
        $totalMachines = $machineModel->countAll();
        
        // Préparer les données pour la vue
        $data = [
            'titre' => 'Bienvenue',
            'horaires' => $horaires,
            'machines' => $machines,
            'totalMembres' => $totalMembres,
            'totalMachines' => $totalMachines
        ];
        
        // Charger la vue d'accueil publique
        return view('home/index', $data);
    }
    
    /**
     * Traiter le formulaire de contact
     */
    public function contact()
    {
        // Récupérer les données du formulaire
        $nom = $this->request->getPost('nom');
        $email = $this->request->getPost('email');
        $telephone = $this->request->getPost('telephone');
        $message = $this->request->getPost('message');
        
        // Validation simple
        if (empty($nom) || empty($email) || empty($message)) {
            return redirect()->back()
                ->with('error', 'Veuillez remplir tous les champs obligatoires.')
                ->withInput();
        }
        
        // Valider le format de l'email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back()
                ->with('error', 'Adresse email invalide.')
                ->withInput();
        }
        
        // ICI : Vous pourriez envoyer un email, enregistrer dans une base, etc.
        // Pour l'instant, on affiche juste un message de succès
        
        // Message de succès
        return redirect()->to('/')
            ->with('success', 'Merci pour votre message ! Nous vous contacterons bientôt.');
    }
}