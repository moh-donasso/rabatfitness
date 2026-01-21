<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Modèle pour gérer les horaires d'ouverture de la salle de sport
 * Gère les heures d'ouverture et fermeture pour chaque jour de la semaine
 */
class HoraireModel extends Model
{
    // === CONFIGURATION DE BASE ===
    
    protected $table      = 'horaires';  // Nom de la table
    protected $primaryKey = 'id';        // Clé primaire
    
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    
    
    // === CHAMPS AUTORISÉS ===
    
    protected $allowedFields = [
        'jour_semaine',      // Jour de la semaine (Lundi, Mardi, etc.)
        'heure_ouverture',   // Heure d'ouverture (format: HH:MM:SS)
        'heure_fermeture',   // Heure de fermeture (format: HH:MM:SS)
        'statut'             // Statut : ouvert ou fermé
    ];
    
    
    // === TIMESTAMPS AUTOMATIQUES ===
    
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    
    
    // === RÈGLES DE VALIDATION ===
    
    protected $validationRules = [
        // Jour de la semaine : obligatoire, doit être l'un des 7 jours
        'jour_semaine' => 'required|in_list[Lundi,Mardi,Mercredi,Jeudi,Vendredi,Samedi,Dimanche]',
        
        // Heure d'ouverture : obligatoire, doit être une heure valide
        'heure_ouverture' => 'required|valid_time',
        
        // Heure de fermeture : obligatoire, doit être une heure valide
        'heure_fermeture' => 'required|valid_time',
        
        // Statut : optionnel, doit être "ouvert" ou "fermé"
        'statut' => 'permit_empty|in_list[ouvert,fermé]'
    ];
    
    protected $skipValidation = false;
    
    
    // === MÉTHODE PERSONNALISÉE ===
    
    /**
     * Récupère les horaires dans l'ordre des jours de la semaine
     * (Du Lundi au Dimanche, pas dans l'ordre alphabétique)
     * 
     * @return array Liste des horaires triés par jour de la semaine
     */
    public function getHorairesOrdonnes()
    {
        // Définir l'ordre correct des jours de la semaine
        $ordre = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'];
        
        // Récupérer tous les horaires de la base de données
        $horaires = $this->findAll();
        
        // Trier les horaires selon l'ordre défini ci-dessus
        // usort = fonction PHP pour trier un tableau avec une fonction personnalisée
        usort($horaires, function($a, $b) use ($ordre) {
            // Comparer la position de chaque jour dans le tableau $ordre
            return array_search($a['jour_semaine'], $ordre) - array_search($b['jour_semaine'], $ordre);
        });
        
        // Retourner les horaires triés
        return $horaires;
    }
}