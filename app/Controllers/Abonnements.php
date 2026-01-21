<?php

namespace App\Controllers;

use App\Models\AbonnementModel;
use App\Models\MembreModel;

/**
 * Contrôleur pour gérer les abonnements
 */
class Abonnements extends BaseController
{
    /**
     * Afficher la liste des abonnements
     */
    public function index()
    {
        $abonnementModel = new AbonnementModel();
        
        // Mettre à jour les statuts expirés
        $abonnementModel->verifierExpirations();
        
        // Récupérer tous les abonnements avec les infos membres
        $abonnements = $abonnementModel->getAbonnementsAvecMembres();
        
        // Récupérer les statistiques
        $stats = $abonnementModel->getStatistiques();
        
        $data = [
            'titre' => 'Gestion des Abonnements',
            'abonnements' => $abonnements,
            'stats' => $stats
        ];
        
        return view('abonnements/index', $data);
    }
    
    /**
     * Afficher le formulaire pour ajouter un abonnement
     */
    public function nouveau()
    {
        $membreModel = new MembreModel();
        
        // Récupérer la liste des membres actifs
        $membres = $membreModel->where('statut', 'actif')->findAll();
        
        $data = [
            'titre' => 'Nouvel Abonnement',
            'membres' => $membres,
            'validation' => \Config\Services::validation()
        ];
        
        return view('abonnements/nouveau', $data);
    }
    
    /**
     * Enregistrer un nouvel abonnement
     */
    public function creer()
    {
        $abonnementModel = new AbonnementModel();
        
        // Récupérer les données du formulaire
        $type_abonnement = $this->request->getPost('type_abonnement');
        $date_debut = $this->request->getPost('date_debut');
        
        // Calculer automatiquement la date de fin
        $date_fin = $abonnementModel->calculerDateFin($date_debut, $type_abonnement);
        
        $data = [
            'membre_id' => $this->request->getPost('membre_id'),
            'type_abonnement' => $type_abonnement,
            'prix' => $this->request->getPost('prix'),
            'date_debut' => $date_debut,
            'date_fin' => $date_fin,
            'statut' => 'actif'
        ];
        
        if ($abonnementModel->insert($data)) {
            return redirect()->to('/abonnements')
                ->with('success', 'Abonnement créé avec succès !');
        } else {
            $errors = $abonnementModel->errors();
            return redirect()->back()->withInput()->with('errors', $errors);
        }
    }
    
    /**
     * Afficher les détails d'un abonnement
     */
    public function voir($id)
    {
        $abonnementModel = new AbonnementModel();
        
        // Récupérer l'abonnement avec les infos du membre
        $abonnement = $abonnementModel->select('abonnements.*, membres.nom, membres.prenom, membres.email, membres.telephone')
                                      ->join('membres', 'membres.id = abonnements.membre_id')
                                      ->where('abonnements.id', $id)
                                      ->first();
        
        if (!$abonnement) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Abonnement non trouvé');
        }
        
        $data = [
            'titre' => 'Détails de l\'abonnement',
            'abonnement' => $abonnement
        ];
        
        return view('abonnements/voir', $data);
    }
    
    /**
     * Afficher le formulaire de modification
     */
    public function modifier($id)
    {
        $abonnementModel = new AbonnementModel();
        $membreModel = new MembreModel();
        
        $abonnement = $abonnementModel->find($id);
        
        if (!$abonnement) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Abonnement non trouvé');
        }
        
        $membres = $membreModel->findAll();
        
        $data = [
            'titre' => 'Modifier l\'abonnement',
            'abonnement' => $abonnement,
            'membres' => $membres,
            'validation' => \Config\Services::validation()
        ];
        
        return view('abonnements/modifier', $data);
    }
    
    /**
     * Enregistrer les modifications
     */
    public function update($id)
    {
        $abonnementModel = new AbonnementModel();
        
        $data = [
            'membre_id' => $this->request->getPost('membre_id'),
            'type_abonnement' => $this->request->getPost('type_abonnement'),
            'prix' => $this->request->getPost('prix'),
            'date_debut' => $this->request->getPost('date_debut'),
            'date_fin' => $this->request->getPost('date_fin'),
            'statut' => $this->request->getPost('statut')
        ];
        
        if ($abonnementModel->update($id, $data)) {
            return redirect()->to('/abonnements')
                ->with('success', 'Abonnement modifié avec succès !');
        } else {
            $errors = $abonnementModel->errors();
            return redirect()->back()->withInput()->with('errors', $errors);
        }
    }
    
    /**
     * Supprimer un abonnement
     */
    public function supprimer($id)
    {
        $abonnementModel = new AbonnementModel();
        
        $abonnement = $abonnementModel->find($id);
        if (!$abonnement) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Abonnement non trouvé');
        }
        
        $abonnementModel->delete($id);
        
        return redirect()->to('/abonnements')
            ->with('success', 'Abonnement supprimé avec succès !');
    }
    
    /**
     * Annuler un abonnement
     */
    public function annuler($id)
    {
        $abonnementModel = new AbonnementModel();
        
        $abonnement = $abonnementModel->find($id);
        if (!$abonnement) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Abonnement non trouvé');
        }
        
        $abonnementModel->update($id, ['statut' => 'annule']);
        
        return redirect()->to('/abonnements')
            ->with('success', 'Abonnement annulé avec succès !');
    }
}