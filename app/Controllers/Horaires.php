<?php

namespace App\Controllers;

use App\Models\HoraireModel;

/**
 * Contrôleur pour gérer les horaires d'ouverture de la salle de sport
 * Permet d'afficher et de modifier les horaires pour chaque jour de la semaine
 */
class Horaires extends BaseController
{
    // === MÉTHODE 1 : AFFICHER LES HORAIRES ===
    
    /**
     * Affiche les horaires d'ouverture de la salle
     * URL : /horaires ou /horaires/index
     */
    public function index()
    {
        // 1. Créer une instance du modèle
        $horaireModel = new HoraireModel();
        
        // 2. Récupérer les horaires dans l'ordre des jours de la semaine
        // Utilise la méthode personnalisée du modèle pour trier du Lundi au Dimanche
        $horaires = $horaireModel->getHorairesOrdonnes();
        
        // 3. Préparer les données pour la vue
        $data = [
            'titre' => 'Horaires d\'ouverture',
            'horaires' => $horaires
        ];
        
        // 4. Charger la vue
        return view('horaires/index', $data);
    }
    
    
    // === MÉTHODE 2 : AFFICHER LE FORMULAIRE DE MODIFICATION ===
    
    /**
     * Affiche le formulaire pour modifier les horaires d'un jour
     * URL : /horaires/modifier/2 (où 2 est l'ID de l'horaire, ex: Mardi)
     * 
     * @param int $id L'identifiant de l'horaire à modifier
     */
    public function modifier($id)
    {
        // 1. Créer une instance du modèle
        $horaireModel = new HoraireModel();
        
        // 2. Récupérer l'horaire à modifier
        $horaire = $horaireModel->find($id);
        
        // 3. Vérifier si l'horaire existe
        if (!$horaire) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Horaire non trouvé');
        }
        
        // 4. Préparer les données pour la vue
        $data = [
            'titre' => 'Modifier les horaires',
            'horaire' => $horaire,
            'validation' => \Config\Services::validation()
        ];
        
        // 5. Charger la vue du formulaire
        return view('horaires/modifier', $data);
    }
    
    
    // === MÉTHODE 3 : ENREGISTRER LES MODIFICATIONS ===
    
    /**
     * Traite le formulaire de modification et met à jour l'horaire
     * URL : /horaires/update/2
     * 
     * @param int $id L'identifiant de l'horaire à mettre à jour
     */
    public function update($id)
    {
        // 1. Créer une instance du modèle
        $horaireModel = new HoraireModel();
        
        // 2. Récupérer les nouvelles données du formulaire
        $data = [
            'jour_semaine' => $this->request->getPost('jour_semaine'),
            'heure_ouverture' => $this->request->getPost('heure_ouverture'),
            'heure_fermeture' => $this->request->getPost('heure_fermeture'),
            'statut' => $this->request->getPost('statut')
        ];
        
        // 3. Essayer de mettre à jour l'horaire
        if ($horaireModel->update($id, $data)) {
            // ✅ SUCCÈS
            return redirect()->to('/horaires')->with('success', 'Horaire modifié avec succès !');
        } else {
            // ❌ ERREUR de validation
            $errors = $horaireModel->errors();
            return redirect()->back()->withInput()->with('errors', $errors);
        }
    }
    
    
    // === MÉTHODE 4 : CHANGER LE STATUT (OUVERT/FERMÉ) ===
    
    /**
     * Change rapidement le statut d'un jour (ouvert/fermé)
     * Utile pour fermer exceptionnellement la salle un jour
     * URL : /horaires/toggleStatut/2
     * 
     * @param int $id L'identifiant de l'horaire
     */
    public function toggleStatut($id)
    {
        // 1. Créer une instance du modèle
        $horaireModel = new HoraireModel();
        
        // 2. Récupérer l'horaire actuel
        $horaire = $horaireModel->find($id);
        
        // 3. Vérifier si l'horaire existe
        if (!$horaire) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Horaire non trouvé');
        }
        
        // 4. Inverser le statut
        // Si "ouvert" → devient "fermé"
        // Si "fermé" → devient "ouvert"
        $nouveauStatut = ($horaire['statut'] === 'ouvert') ? 'fermé' : 'ouvert';
        
        // 5. Mettre à jour le statut
        $horaireModel->update($id, ['statut' => $nouveauStatut]);
        
        // 6. Rediriger avec un message
        $message = ($nouveauStatut === 'fermé') 
            ? 'La salle est maintenant fermée ce jour-là' 
            : 'La salle est maintenant ouverte ce jour-là';
            
        return redirect()->to('/horaires')->with('success', $message);
    }
}