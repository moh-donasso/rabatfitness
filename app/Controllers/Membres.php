<?php

// Déclaration du namespace (emplacement du fichier)
namespace App\Controllers;

// Importation du modèle des membres
use App\Models\MembreModel;

/**
 * Contrôleur pour gérer les membres de la salle de sport
 * Gère toutes les actions : afficher, ajouter, modifier, supprimer
 */
class Membres extends BaseController
{
    // === MÉTHODE 1 : AFFICHER LA LISTE DES MEMBRES ===
    
    /**
     * Affiche la liste de tous les membres
     * URL : /membres ou /membres/index
     */
    public function index()
    {
        // 1. Créer une instance du modèle
        $membreModel = new MembreModel();
        
        // 2. Récupérer tous les membres de la base de données
        // findAll() = SELECT * FROM membres
        $membres = $membreModel->findAll();
        
        // 3. Préparer les données à envoyer à la vue
        $data = [
            'titre' => 'Liste des membres',  // Titre de la page
            'membres' => $membres             // Tableau des membres
        ];
        
        // 4. Charger la vue et lui passer les données
        // La vue va afficher la liste des membres en HTML
        return view('membres/index', $data);
    }
    
    
    // === MÉTHODE 2 : AFFICHER LE FORMULAIRE D'AJOUT ===
    
    /**
     * Affiche le formulaire pour ajouter un nouveau membre
     * URL : /membres/nouveau
     */
    public function nouveau()
    {
        // Préparer les données pour la vue
        $data = [
            'titre' => 'Ajouter un membre',
            'validation' => \Config\Services::validation()  // Pour afficher les erreurs
        ];
        
        // Charger la vue du formulaire d'ajout
        return view('membres/nouveau', $data);
    }
    
    
    // === MÉTHODE 3 : ENREGISTRER UN NOUVEAU MEMBRE ===
    
    /**
     * Traite le formulaire d'ajout et enregistre le nouveau membre
     * URL : /membres/creer (appelé par le formulaire)
     */
    public function creer()
    {
        // 1. Créer une instance du modèle
        $membreModel = new MembreModel();
        
        // 2. Récupérer les données du formulaire
        // $this->request = objet qui contient les données envoyées
        // getPost('nom') = récupère la valeur du champ "nom" du formulaire
        $data = [
            'nom' => $this->request->getPost('nom'),
            'prenom' => $this->request->getPost('prenom'),
            'email' => $this->request->getPost('email'),
            'telephone' => $this->request->getPost('telephone'),
            'date_naissance' => $this->request->getPost('date_naissance'),
            'date_inscription' => date('Y-m-d'),  // Date du jour
            'statut' => 'actif'                    // Par défaut : actif
        ];
        
        // 3. Essayer d'insérer les données dans la base
        // Le modèle va valider automatiquement les données
        if ($membreModel->insert($data)) {
            // ✅ SUCCÈS : Les données sont valides et ont été enregistrées
            
            // Rediriger vers la liste des membres avec un message de succès
            // with('success', ...) = enregistre un message temporaire
            return redirect()->to('/membres')->with('success', 'Membre ajouté avec succès !');
        } else {
            // ❌ ERREUR : Les données ne sont pas valides
            
            // Récupérer les erreurs de validation
            $errors = $membreModel->errors();
            
            // Rediriger vers le formulaire avec :
            // - withInput() = conserve les données saisies
            // - with('errors', ...) = envoie les messages d'erreur
            return redirect()->back()->withInput()->with('errors', $errors);
        }
    }
    
    
    // === MÉTHODE 4 : AFFICHER LES DÉTAILS D'UN MEMBRE ===
    
    /**
     * Affiche les détails d'un membre spécifique
     * URL : /membres/voir/5 (où 5 est l'ID du membre)
     * 
     * @param int $id L'identifiant du membre
     */
    public function voir($id)
    {
        // 1. Créer une instance du modèle
        $membreModel = new MembreModel();
        
        // 2. Récupérer le membre avec cet ID
        // find($id) = SELECT * FROM membres WHERE id = $id
        $membre = $membreModel->find($id);
        
        // 3. Vérifier si le membre existe
        if (!$membre) {
            // Si le membre n'existe pas, afficher une erreur 404
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Membre non trouvé');
        }
        
        // 4. Préparer les données pour la vue
        $data = [
            'titre' => 'Détails du membre',
            'membre' => $membre
        ];
        
        // 5. Charger la vue des détails
        return view('membres/voir', $data);
    }
    
    
    // === MÉTHODE 5 : AFFICHER LE FORMULAIRE DE MODIFICATION ===
    
    /**
     * Affiche le formulaire pour modifier un membre
     * URL : /membres/modifier/5
     * 
     * @param int $id L'identifiant du membre à modifier
     */
    public function modifier($id)
    {
        // 1. Créer une instance du modèle
        $membreModel = new MembreModel();
        
        // 2. Récupérer le membre à modifier
        $membre = $membreModel->find($id);
        
        // 3. Vérifier si le membre existe
        if (!$membre) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Membre non trouvé');
        }
        
        // 4. Préparer les données pour la vue
        $data = [
            'titre' => 'Modifier le membre',
            'membre' => $membre,
            'validation' => \Config\Services::validation()
        ];
        
        // 5. Charger la vue du formulaire de modification
        return view('membres/modifier', $data);
    }
    
    
    // === MÉTHODE 6 : ENREGISTRER LES MODIFICATIONS ===
    
    /**
     * Traite le formulaire de modification et met à jour le membre
     * URL : /membres/update/5
     * 
     * @param int $id L'identifiant du membre à mettre à jour
     */
    public function update($id)
    {
        // 1. Créer une instance du modèle
        $membreModel = new MembreModel();
        
        // 2. Récupérer les nouvelles données du formulaire
        $data = [
            'nom' => $this->request->getPost('nom'),
            'prenom' => $this->request->getPost('prenom'),
            'email' => $this->request->getPost('email'),
            'telephone' => $this->request->getPost('telephone'),
            'date_naissance' => $this->request->getPost('date_naissance'),
            'statut' => $this->request->getPost('statut')
        ];
        
        // 3. Essayer de mettre à jour le membre
        // update($id, $data) = UPDATE membres SET ... WHERE id = $id
        if ($membreModel->update($id, $data)) {
            // ✅ SUCCÈS
            return redirect()->to('/membres')->with('success', 'Membre modifié avec succès !');
        } else {
            // ❌ ERREUR de validation
            $errors = $membreModel->errors();
            return redirect()->back()->withInput()->with('errors', $errors);
        }
    }
    
    
    // === MÉTHODE 7 : SUPPRIMER UN MEMBRE ===
    
    /**
     * Supprime un membre de la base de données
     * URL : /membres/supprimer/5
     * 
     * @param int $id L'identifiant du membre à supprimer
     */
    public function supprimer($id)
    {
        // 1. Créer une instance du modèle
        $membreModel = new MembreModel();
        
        // 2. Vérifier si le membre existe
        $membre = $membreModel->find($id);
        if (!$membre) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Membre non trouvé');
        }
        
        // 3. Supprimer le membre
        // delete($id) = DELETE FROM membres WHERE id = $id
        $membreModel->delete($id);
        
        // 4. Rediriger avec un message de confirmation
        return redirect()->to('/membres')->with('success', 'Membre supprimé avec succès !');
    }
}