<?php

namespace App\Controllers;

use App\Models\MachineModel;

/**
 * Contrôleur pour gérer les machines et équipements de la salle
 * Permet d'afficher, ajouter, modifier et supprimer des machines
 */
class Machines extends BaseController
{
    // === MÉTHODE 1 : AFFICHER LA LISTE DES MACHINES ===
    
    /**
     * Affiche la liste de toutes les machines
     * Peut être filtrée par catégorie
     * URL : /machines ou /machines/index
     * URL avec filtre : /machines?categorie=cardio
     */
    public function index()
    {
        // 1. Créer une instance du modèle
        $machineModel = new MachineModel();
        
        // 2. Vérifier si un filtre de catégorie est demandé
        // getGet('categorie') récupère le paramètre dans l'URL (?categorie=cardio)
        $categorie = $this->request->getGet('categorie');
        
        // 3. Récupérer les machines (filtrées ou toutes)
        if ($categorie) {
            // Si une catégorie est spécifiée, filtrer les machines
            $machines = $machineModel->getMachinesParCategorie($categorie);
            $titre = 'Machines - Catégorie : ' . ucfirst($categorie);
        } else {
            // Sinon, récupérer toutes les machines
            $machines = $machineModel->findAll();
            $titre = 'Toutes les machines';
        }
        
        // 4. Préparer les données pour la vue
        $data = [
            'titre' => $titre,
            'machines' => $machines,
            'categorieActive' => $categorie  // Pour savoir quelle catégorie est active
        ];
        
        // 5. Charger la vue
        return view('machines/index', $data);
    }
    
    
    // === MÉTHODE 2 : AFFICHER LES DÉTAILS D'UNE MACHINE ===
    
    /**
     * Affiche les détails complets d'une machine
     * URL : /machines/voir/3
     * 
     * @param int $id L'identifiant de la machine
     */
    public function voir($id)
    {
        // 1. Créer une instance du modèle
        $machineModel = new MachineModel();
        
        // 2. Récupérer la machine
        $machine = $machineModel->find($id);
        
        // 3. Vérifier si la machine existe
        if (!$machine) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Machine non trouvée');
        }
        
        // 4. Préparer les données pour la vue
        $data = [
            'titre' => $machine['nom'],
            'machine' => $machine
        ];
        
        // 5. Charger la vue des détails
        return view('machines/voir', $data);
    }
    
    
    // === MÉTHODE 3 : AFFICHER LE FORMULAIRE D'AJOUT ===
    
    /**
     * Affiche le formulaire pour ajouter une nouvelle machine
     * URL : /machines/nouveau
     */
    public function nouveau()
    {
        // Préparer les données pour la vue
        $data = [
            'titre' => 'Ajouter une machine',
            'validation' => \Config\Services::validation()
        ];
        
        // Charger la vue du formulaire
        return view('machines/nouveau', $data);
    }
    
    
    // === MÉTHODE 4 : ENREGISTRER UNE NOUVELLE MACHINE ===
    
    /**
     * Traite le formulaire d'ajout et enregistre la nouvelle machine
     * URL : /machines/creer
     */
    public function creer()
    {
        // 1. Créer une instance du modèle
        $machineModel = new MachineModel();
        
        // 2. Récupérer les données du formulaire
        $data = [
            'nom' => $this->request->getPost('nom'),
            'categorie' => $this->request->getPost('categorie'),
            'description' => $this->request->getPost('description'),
            'muscles_cibles' => $this->request->getPost('muscles_cibles'),
            'difficulte' => $this->request->getPost('difficulte'),
            'disponible' => $this->request->getPost('disponible') ? 1 : 0  // Checkbox
        ];
        
        // 3. Gérer l'upload de l'image (si une image est téléchargée)
        $image = $this->request->getFile('image');
        
        // Vérifier si un fichier a été uploadé et s'il est valide
        if ($image && $image->isValid() && !$image->hasMoved()) {
            // Générer un nom aléatoire pour l'image
            $nouveauNom = $image->getRandomName();
            
            // Déplacer l'image dans le dossier public/uploads/machines/
            $image->move(WRITEPATH . '../public/uploads/machines', $nouveauNom);
            
            // Ajouter le nom de l'image aux données
            $data['image'] = $nouveauNom;
        }
        
        // 4. Essayer d'insérer les données
        if ($machineModel->insert($data)) {
            // ✅ SUCCÈS
            return redirect()->to('/machines')->with('success', 'Machine ajoutée avec succès !');
        } else {
            // ❌ ERREUR
            $errors = $machineModel->errors();
            return redirect()->back()->withInput()->with('errors', $errors);
        }
    }
    
    
    // === MÉTHODE 5 : AFFICHER LE FORMULAIRE DE MODIFICATION ===
    
    /**
     * Affiche le formulaire pour modifier une machine
     * URL : /machines/modifier/3
     * 
     * @param int $id L'identifiant de la machine à modifier
     */
    public function modifier($id)
    {
        // 1. Créer une instance du modèle
        $machineModel = new MachineModel();
        
        // 2. Récupérer la machine
        $machine = $machineModel->find($id);
        
        // 3. Vérifier si la machine existe
        if (!$machine) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Machine non trouvée');
        }
        
        // 4. Préparer les données pour la vue
        $data = [
            'titre' => 'Modifier la machine',
            'machine' => $machine,
            'validation' => \Config\Services::validation()
        ];
        
        // 5. Charger la vue du formulaire
        return view('machines/modifier', $data);
    }
    
    
    // === MÉTHODE 6 : ENREGISTRER LES MODIFICATIONS ===
    
    /**
     * Traite le formulaire de modification et met à jour la machine
     * URL : /machines/update/3
     * 
     * @param int $id L'identifiant de la machine à mettre à jour
     */
    public function update($id)
    {
        // 1. Créer une instance du modèle
        $machineModel = new MachineModel();
        
        // 2. Récupérer la machine actuelle (pour garder l'ancienne image si besoin)
        $machineActuelle = $machineModel->find($id);
        
        // 3. Récupérer les nouvelles données du formulaire
        $data = [
            'nom' => $this->request->getPost('nom'),
            'categorie' => $this->request->getPost('categorie'),
            'description' => $this->request->getPost('description'),
            'muscles_cibles' => $this->request->getPost('muscles_cibles'),
            'difficulte' => $this->request->getPost('difficulte'),
            'disponible' => $this->request->getPost('disponible') ? 1 : 0
        ];
        
        // 4. Gérer l'upload d'une nouvelle image (optionnel)
        $image = $this->request->getFile('image');
        
        if ($image && $image->isValid() && !$image->hasMoved()) {
            // Supprimer l'ancienne image si elle existe
            if (!empty($machineActuelle['image'])) {
                $ancienneImage = WRITEPATH . '../public/uploads/machines/' . $machineActuelle['image'];
                if (file_exists($ancienneImage)) {
                    unlink($ancienneImage);  // Supprimer le fichier
                }
            }
            
            // Uploader la nouvelle image
            $nouveauNom = $image->getRandomName();
            $image->move(WRITEPATH . '../public/uploads/machines', $nouveauNom);
            $data['image'] = $nouveauNom;
        }
        
        // 5. Essayer de mettre à jour la machine
        if ($machineModel->update($id, $data)) {
            // ✅ SUCCÈS
            return redirect()->to('/machines')->with('success', 'Machine modifiée avec succès !');
        } else {
            // ❌ ERREUR
            $errors = $machineModel->errors();
            return redirect()->back()->withInput()->with('errors', $errors);
        }
    }
    
    
    // === MÉTHODE 7 : SUPPRIMER UNE MACHINE ===
    
    /**
     * Supprime une machine de la base de données
     * URL : /machines/supprimer/3
     * 
     * @param int $id L'identifiant de la machine à supprimer
     */
    public function supprimer($id)
    {
        // 1. Créer une instance du modèle
        $machineModel = new MachineModel();
        
        // 2. Récupérer la machine (pour supprimer son image)
        $machine = $machineModel->find($id);
        
        // 3. Vérifier si la machine existe
        if (!$machine) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Machine non trouvée');
        }
        
        // 4. Supprimer l'image associée (si elle existe)
        if (!empty($machine['image'])) {
            $cheminImage = WRITEPATH . '../public/uploads/machines/' . $machine['image'];
            if (file_exists($cheminImage)) {
                unlink($cheminImage);  // Supprimer le fichier
            }
        }
        
        // 5. Supprimer la machine de la base de données
        $machineModel->delete($id);
        
        // 6. Rediriger avec un message
        return redirect()->to('/machines')->with('success', 'Machine supprimée avec succès !');
    }
    
    
    // === MÉTHODE 8 : CHANGER LA DISPONIBILITÉ ===
    
    /**
     * Change rapidement le statut de disponibilité d'une machine
     * Utile pour marquer une machine en maintenance
     * URL : /machines/toggleDisponibilite/3
     * 
     * @param int $id L'identifiant de la machine
     */
    public function toggleDisponibilite($id)
    {
        // 1. Créer une instance du modèle
        $machineModel = new MachineModel();
        
        // 2. Récupérer la machine
        $machine = $machineModel->find($id);
        
        // 3. Vérifier si la machine existe
        if (!$machine) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Machine non trouvée');
        }
        
        // 4. Inverser la disponibilité
        // Si disponible (1) → devient indisponible (0)
        // Si indisponible (0) → devient disponible (1)
        $nouvelleDisponibilite = ($machine['disponible'] == 1) ? 0 : 1;
        
        // 5. Mettre à jour
        $machineModel->update($id, ['disponible' => $nouvelleDisponibilite]);
        
        // 6. Message personnalisé
        $message = ($nouvelleDisponibilite == 0) 
            ? 'Machine marquée comme indisponible' 
            : 'Machine marquée comme disponible';
            
        return redirect()->to('/machines')->with('success', $message);
    }
}