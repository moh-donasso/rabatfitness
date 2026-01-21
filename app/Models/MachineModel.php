<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Modèle pour gérer les machines et équipements de la salle de sport
 * Gère la liste des machines, leurs caractéristiques et leur disponibilité
 */
class MachineModel extends Model
{
    // === CONFIGURATION DE BASE ===
    
    protected $table      = 'machines';  // Nom de la table
    protected $primaryKey = 'id';        // Clé primaire
    
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    
    
    // === CHAMPS AUTORISÉS ===
    
    protected $allowedFields = [
        'nom',              // Nom de la machine (ex: "Tapis de course")
        'categorie',        // Catégorie (cardio, musculation, etc.)
        'description',      // Description détaillée de la machine
        'image',            // Nom du fichier image
        'muscles_cibles',   // Muscles travaillés (ex: "Jambes, Fessiers")
        'difficulte',       // Niveau de difficulté
        'disponible'        // Machine disponible ou en maintenance (0 ou 1)
    ];
    
    
    // === TIMESTAMPS AUTOMATIQUES ===
    
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    
    
    // === RÈGLES DE VALIDATION ===
    
    protected $validationRules = [
        // Nom : obligatoire, minimum 3 caractères, maximum 150 caractères
        'nom' => 'required|min_length[3]|max_length[150]',
        
        // Catégorie : obligatoire, doit être l'une des 4 catégories définies
        'categorie' => 'required|in_list[cardio,musculation,poids_libres,fonctionnel]',
        
        // Description : optionnel (pas de limite de longueur = TEXT dans la BD)
        'description' => 'permit_empty',
        
        // Muscles ciblés : optionnel, maximum 255 caractères
        'muscles_cibles' => 'permit_empty|max_length[255]',
        
        // Difficulté : optionnel, doit être l'un des 3 niveaux
        'difficulte' => 'permit_empty|in_list[débutant,intermédiaire,avancé]',
        
        // Disponible : optionnel, doit être 0 (non dispo) ou 1 (disponible)
        'disponible' => 'permit_empty|in_list[0,1]'
    ];
    
    protected $skipValidation = false;
    
    
    // === MÉTHODE PERSONNALISÉE ===
    
    /**
     * Récupère les machines filtrées par catégorie
     * Si aucune catégorie n'est spécifiée, retourne toutes les machines
     * 
     * @param string|null $categorie Nom de la catégorie (cardio, musculation, etc.)
     * @return array Liste des machines
     * 
     * Exemple d'utilisation :
     * $machines = $model->getMachinesParCategorie('cardio');
     * $toutesMachines = $model->getMachinesParCategorie();
     */
    public function getMachinesParCategorie($categorie = null)
    {
        // Si une catégorie est spécifiée
        if ($categorie) {
            // Filtrer les machines par cette catégorie
            return $this->where('categorie', $categorie)->findAll();
        }
        
        // Sinon, retourner toutes les machines
        return $this->findAll();
    }
}