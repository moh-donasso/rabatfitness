<?php

namespace App\Controllers;

use App\Models\MembreModel;
use App\Models\HoraireModel;
use App\Models\MachineModel;
use App\Models\AbonnementModel;

/**
 * Contrôleur pour le dashboard admin
 */
class Admin extends BaseController
{
    public function dashboard()
    {
        $membreModel = new MembreModel();
        $horaireModel = new HoraireModel();
        $machineModel = new MachineModel();
        $abonnementModel = new AbonnementModel();
        
        // Mettre à jour les statuts expirés
        $abonnementModel->verifierExpirations();
        
        // Statistiques membres
        $totalMembres = $membreModel->countAll();
        $membresActifs = $membreModel->where('statut', 'actif')->countAllResults();
        $membresInactifs = $membreModel->where('statut', 'inactif')->countAllResults();
        
        // Statistiques machines
        $totalMachines = $machineModel->countAll();
        $machinesDisponibles = $machineModel->where('disponible', 1)->countAllResults();
        $machinesEnMaintenance = $machineModel->where('disponible', 0)->countAllResults();
        
        // Statistiques abonnements
        $statsAbonnements = $abonnementModel->getStatistiques();
        
        // Derniers membres
        $derniersMembres = $membreModel->orderBy('date_inscription', 'DESC')->limit(5)->findAll();
        
        // Abonnements qui expirent bientôt (dans les 7 prochains jours)
        $dateLimit = date('Y-m-d', strtotime('+7 days'));
        $abonnementsExpirantBientot = $abonnementModel
            ->where('statut', 'actif')
            ->where('date_fin <=', $dateLimit)
            ->where('date_fin >=', date('Y-m-d'))
            ->findAll();
        
        $data = [
            'titre' => 'Dashboard Admin',
            'totalMembres' => $totalMembres,
            'membresActifs' => $membresActifs,
            'membresInactifs' => $membresInactifs,
            'totalMachines' => $totalMachines,
            'machinesDisponibles' => $machinesDisponibles,
            'machinesEnMaintenance' => $machinesEnMaintenance,
            'statsAbonnements' => $statsAbonnements,
            'derniersMembres' => $derniersMembres,
            'abonnementsExpirantBientot' => $abonnementsExpirantBientot
        ];
        
        return view('admin/dashboard', $data);
    }
}