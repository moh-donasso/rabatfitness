<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Modèle pour gérer les abonnements
 */
class AbonnementModel extends Model
{
    protected $table      = 'abonnements';
    protected $primaryKey = 'id';
    
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    
    protected $allowedFields = [
        'membre_id',
        'type_abonnement',
        'prix',
        'date_debut',
        'date_fin',
        'statut'
    ];
    
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    
    protected $validationRules = [
        'membre_id' => 'required|integer',
        'type_abonnement' => 'required|in_list[mensuel,trimestriel,semestriel,annuel]',
        'prix' => 'required|decimal',
        'date_debut' => 'required|valid_date',
        'date_fin' => 'required|valid_date',
        'statut' => 'permit_empty|in_list[actif,expire,annule]'
    ];
    
    protected $skipValidation = false;
    
    /**
     * Récupérer tous les abonnements avec les informations des membres
     */
    public function getAbonnementsAvecMembres()
    {
        return $this->select('abonnements.*, membres.nom, membres.prenom, membres.email')
                    ->join('membres', 'membres.id = abonnements.membre_id')
                    ->orderBy('abonnements.date_debut', 'DESC')
                    ->findAll();
    }
    
    /**
     * Récupérer les abonnements d'un membre spécifique
     */
    public function getAbonnementsByMembre($membre_id)
    {
        return $this->where('membre_id', $membre_id)
                    ->orderBy('date_debut', 'DESC')
                    ->findAll();
    }
    
    /**
     * Vérifier et mettre à jour les statuts expirés
     */
    public function verifierExpirations()
    {
        $today = date('Y-m-d');
        
        // Mettre à jour les abonnements expirés
        return $this->where('date_fin <', $today)
                    ->where('statut', 'actif')
                    ->set(['statut' => 'expire'])
                    ->update();
    }
    
    /**
     * Obtenir les statistiques des abonnements
     */
    public function getStatistiques()
    {
        $total = $this->countAll();
        $actifs = $this->where('statut', 'actif')->countAllResults();
        $expires = $this->where('statut', 'expire')->countAllResults();
        $annules = $this->where('statut', 'annule')->countAllResults();
        
        return [
            'total' => $total,
            'actifs' => $actifs,
            'expires' => $expires,
            'annules' => $annules
        ];
    }
    
    /**
     * Calculer la date de fin selon le type d'abonnement
     */
    public function calculerDateFin($date_debut, $type_abonnement)
    {
        $date = new \DateTime($date_debut);
        
        switch ($type_abonnement) {
            case 'mensuel':
                $date->modify('+1 month');
                break;
            case 'trimestriel':
                $date->modify('+3 months');
                break;
            case 'semestriel':
                $date->modify('+6 months');
                break;
            case 'annuel':
                $date->modify('+1 year');
                break;
        }
        
        return $date->format('Y-m-d');
    }
}