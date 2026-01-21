<?php
/**
 * Vue : Dashboard Administrateur
 * Vue d'ensemble de la salle de sport pour l'admin
 */
?>

<!-- Inclure le header -->
<?= view('layout/header') ?>

<!-- Titre de la page -->
<div class="mb-4">
    <h1>
        <i class="bi bi-speedometer2"></i> Dashboard Administrateur
    </h1>
    <p class="text-muted">
        Bienvenue, <strong><?= session()->get('admin_prenom') ?> <?= session()->get('admin_nom') ?></strong>
    </p>
</div>

<!-- Cartes de statistiques -->
<div class="row mb-4">
    
    <!-- Carte 1 : Total Membres -->
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title text-uppercase mb-0">Membres</h6>
                        <h2 class="mb-0"><?= $totalMembres ?></h2>
                        <small><?= $membresActifs ?> actifs / <?= $membresInactifs ?> inactifs</small>
                    </div>
                    <div>
                        <i class="bi bi-people" style="font-size: 3rem; opacity: 0.5;"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-primary bg-opacity-75">
                <a href="<?= base_url('membres') ?>" class="text-white text-decoration-none">
                    Gérer les membres <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
    
    <!-- Carte 2 : Membres Actifs -->
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title text-uppercase mb-0">Actifs</h6>
                        <h2 class="mb-0"><?= $membresActifs ?></h2>
                        <small><?= $totalMembres > 0 ? round(($membresActifs / $totalMembres) * 100) : 0 ?>% des membres</small>
                    </div>
                    <div>
                        <i class="bi bi-person-check" style="font-size: 3rem; opacity: 0.5;"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-success bg-opacity-75">
                <span class="text-white">Membres en activité</span>
            </div>
        </div>
    </div>
    
    <!-- Carte 3 : Total Machines -->
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title text-uppercase mb-0">Machines</h6>
                        <h2 class="mb-0"><?= $totalMachines ?></h2>
                        <small><?= $machinesDisponibles ?> disponibles</small>
                    </div>
                    <div>
                        <i class="bi bi-gear" style="font-size: 3rem; opacity: 0.5;"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-warning bg-opacity-75">
                <a href="<?= base_url('machines') ?>" class="text-white text-decoration-none">
                    Gérer les machines <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
    
    <!-- Carte 4 : Machines en Maintenance -->
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-danger">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title text-uppercase mb-0">Maintenance</h6>
                        <h2 class="mb-0"><?= $machinesEnMaintenance ?></h2>
                        <small><?= $totalMachines > 0 ? round(($machinesEnMaintenance / $totalMachines) * 100) : 0 ?>% des machines</small>
                    </div>
                    <div>
                        <i class="bi bi-tools" style="font-size: 3rem; opacity: 0.5;"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-danger bg-opacity-75">
                <span class="text-white">Machines hors service</span>
            </div>
        </div>
    </div>
    
</div>
</div>

<!-- Nouvelle section : Statistiques Abonnements -->
<div class="row mb-4">
    <div class="col-12">
        <h4 class="mb-3">
            <i class="bi bi-credit-card"></i> Abonnements
        </h4>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-info">
            <div class="card-body text-center">
                <h3><?= $statsAbonnements['total'] ?></h3>
                <p class="mb-0">Total Abonnements</p>
            </div>
            <div class="card-footer bg-info bg-opacity-75">
                <a href="<?= base_url('abonnements') ?>" class="text-white text-decoration-none">
                    Voir tous <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-success">
            <div class="card-body text-center">
                <h3><?= $statsAbonnements['actifs'] ?></h3>
                <p class="mb-0">Actifs</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-danger">
            <div class="card-body text-center">
                <h3><?= $statsAbonnements['expires'] ?></h3>
                <p class="mb-0">Expirés</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-secondary">
            <div class="card-body text-center">
                <h3><?= $statsAbonnements['annules'] ?></h3>
                <p class="mb-0">Annulés</p>
            </div>
        </div>
    </div>
</div>

<!-- Alerte : Abonnements expirant bientôt -->
<?php if (!empty($abonnementsExpirantBientot)): ?>
    <div class="row mb-4">
        <div class="col-12">
            <div class="alert alert-warning">
                <h5 class="alert-heading">
                    <i class="bi bi-exclamation-triangle"></i> 
                    <?= count($abonnementsExpirantBientot) ?> abonnement(s) expire(nt) dans les 7 prochains jours
                </h5>
                <ul class="mb-0">
                    <?php foreach ($abonnementsExpirantBientot as $abo): ?>
                        <?php
                        // Récupérer les infos du membre
                        $membreModel = new \App\Models\MembreModel();
                        $membre = $membreModel->find($abo['membre_id']);
                        $jours_restants = ceil((strtotime($abo['date_fin']) - time()) / (60 * 60 * 24));
                        ?>
                        <li>
                            <strong><?= esc($membre['nom']) ?> <?= esc($membre['prenom']) ?></strong> - 
                            Expire le <?= date('d/m/Y', strtotime($abo['date_fin'])) ?> 
                            (dans <?= $jours_restants ?> jour<?= $jours_restants > 1 ? 's' : '' ?>)
                        </li>
                    <?php endforeach; ?>
                </ul>
                <hr>
                <a href="<?= base_url('abonnements') ?>" class="btn btn-warning btn-sm">
                    <i class="bi bi-credit-card"></i> Gérer les abonnements
                </a>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Section membres -->
<div class="row">

<!-- Derniers membres inscrits -->
<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">
                    <i class="bi bi-person-plus"></i> Derniers membres inscrits
                </h5>
            </div>
            <div class="card-body">
                <?php if (!empty($derniersMembres)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Nom</th>
                                    <th>Email</th>
                                    <th>Téléphone</th>
                                    <th>Inscription</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($derniersMembres as $membre): ?>
                                    <tr>
                                        <td>
                                            <strong><?= esc($membre['nom']) ?> <?= esc($membre['prenom']) ?></strong>
                                        </td>
                                        <td><?= esc($membre['email']) ?></td>
                                        <td><?= esc($membre['telephone']) ?></td>
                                        <td><?= date('d/m/Y', strtotime($membre['date_inscription'])) ?></td>
                                        <td>
                                            <?php if ($membre['statut'] === 'actif'): ?>
                                                <span class="badge bg-success">Actif</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Inactif</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="<?= base_url('membres/voir/' . $membre['id']) ?>" 
                                               class="btn btn-sm btn-info">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="text-end">
                        <a href="<?= base_url('membres') ?>" class="btn btn-primary">
                            Voir tous les membres <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                <?php else: ?>
                    <p class="text-muted mb-0">Aucun membre inscrit pour le moment.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Accès rapide -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">
                    <i class="bi bi-lightning"></i> Accès rapide
                </h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    
                    <div class="col-md-3 mb-3">
                        <a href="<?= base_url('membres/nouveau') ?>" class="text-decoration-none">
                            <div class="p-4 border rounded">
                                <i class="bi bi-person-plus display-4 text-primary"></i>
                                <p class="mt-2 mb-0"><strong>Ajouter un membre</strong></p>
                            </div>
                        </a>
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <a href="<?= base_url('membres') ?>" class="text-decoration-none">
                            <div class="p-4 border rounded">
                                <i class="bi bi-people display-4 text-success"></i>
                                <p class="mt-2 mb-0"><strong>Gérer les membres</strong></p>
                            </div>
                        </a>
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <a href="<?= base_url('machines/nouveau') ?>" class="text-decoration-none">
                            <div class="p-4 border rounded">
                                <i class="bi bi-plus-circle display-4 text-warning"></i>
                                <p class="mt-2 mb-0"><strong>Ajouter une machine</strong></p>
                            </div>
                        </a>
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <a href="<?= base_url('horaires') ?>" class="text-decoration-none">
                            <div class="p-4 border rounded">
                                <i class="bi bi-clock display-4 text-info"></i>
                                <p class="mt-2 mb-0"><strong>Gérer les horaires</strong></p>
                            </div>
                        </a>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Inclure le footer -->
<?= view('layout/footer') ?>