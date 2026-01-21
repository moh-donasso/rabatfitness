<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Modèle pour gérer les administrateurs
 */
class AdminModel extends Model
{
    protected $table      = 'admins';
    protected $primaryKey = 'id';
    
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    
    protected $allowedFields = [
        'username',
        'email',
        'password',
        'nom',
        'prenom'
    ];
    
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    
    /**
     * Vérifier les identifiants de connexion
     * 
     * @param string $username Nom d'utilisateur ou email
     * @param string $password Mot de passe
     * @return array|null Retourne l'admin si les identifiants sont corrects, null sinon
     */
    public function verifierConnexion($username, $password)
    {
        // Chercher l'admin par username ou email
        $admin = $this->where('username', $username)
                      ->orWhere('email', $username)
                      ->first();
        
        // Si l'admin n'existe pas
        if (!$admin) {
            return null;
        }
        
        // Vérifier le mot de passe
        if (password_verify($password, $admin['password'])) {
            // Mot de passe correct, retourner l'admin (sans le mot de passe)
            unset($admin['password']);
            return $admin;
        }
        
        // Mot de passe incorrect
        return null;
    }
}