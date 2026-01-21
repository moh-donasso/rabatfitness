<?php

// Déclaration du namespace (emplacement du fichier dans la structure)
namespace App\Models;

// Importation de la classe Model de CodeIgniter
use CodeIgniter\Model;

/**
 * Modèle pour gérer les membres de la salle de sport
 * Ce fichier gère toutes les opérations sur la table "membres" de la base de données
 */
class MembreModel extends Model
{
    // === CONFIGURATION DE BASE ===
    
    // Nom de la table dans la base de données
    protected $table      = 'membres';
    
    // Nom de la colonne qui sert de clé primaire (identifiant unique)
    protected $primaryKey = 'id';
    
    // Active l'auto-incrémentation de l'ID (l'ID augmente automatiquement : 1, 2, 3...)
    protected $useAutoIncrement = true;
    
    // Type de retour des données : 'array' = tableau, 'object' = objet
    protected $returnType = 'array';
    
    // Soft deletes désactivé (les suppressions sont définitives, pas de "corbeille")
    protected $useSoftDeletes = false;
    
    
    // === CHAMPS AUTORISÉS ===
    
    // Liste des champs que l'on peut insérer ou modifier dans la base de données
    // Sécurité : seuls ces champs peuvent être modifiés via le modèle
    protected $allowedFields = [
        'nom',               // Nom du membre
        'prenom',            // Prénom du membre
        'email',             // Email du membre
        'telephone',         // Numéro de téléphone
        'date_naissance',    // Date de naissance
        'date_inscription',  // Date d'inscription à la salle
        'statut',            // Statut : actif ou inactif
        'photo'              // Nom du fichier photo
    ];
    
    
    // === TIMESTAMPS AUTOMATIQUES ===
    
    // Active la gestion automatique des dates de création et modification
    protected $useTimestamps = true;
    
    // Nom du champ pour la date de création (rempli automatiquement à l'insertion)
    protected $createdField  = 'created_at';
    
    // Nom du champ pour la date de modification (mis à jour automatiquement)
    protected $updatedField  = 'updated_at';
    
    
    // === RÈGLES DE VALIDATION ===
    
    // Règles pour valider les données avant de les enregistrer dans la base
protected $validationRules = [
    'nom' => 'required|min_length[2]|max_length[100]',
    'prenom' => 'required|min_length[2]|max_length[100]',
    // EMAIL CORRIGÉ : retire temporairement is_unique pour la modification
    'email' => 'required|valid_email',
    'telephone' => 'permit_empty|max_length[20]',
    'date_naissance' => 'permit_empty|valid_date',
    'date_inscription' => 'required|valid_date',
    'statut' => 'permit_empty|in_list[actif,inactif]'
];
    
    
    // === MESSAGES D'ERREUR PERSONNALISÉS ===
    
    // Messages personnalisés pour certaines erreurs de validation
    protected $validationMessages = [
        'email' => [
            // Message affiché si l'email existe déjà dans la base de données
            'is_unique' => 'Cet email est déjà utilisé.'
        ]
    ];
    
    // Active la validation (false = pas de validation automatique)
    protected $skipValidation = false;
}