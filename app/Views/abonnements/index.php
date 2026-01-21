<?php
/**
 * Vue : Liste des abonnements
 */
?>

<!-- Inclure le header -->
<?= view('layout/header') ?>

<!-- En-tête avec bouton d'ajout -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>
        <i class="bi bi-credit-card"></i> <?= esc($titre) ?>
    </h1>
    
    <a href="<?= base_url('abonnements/nouveau') ?>" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Nouvel Abonnement
    </a>
</div>

<!-- Statistiques -->
<div class="row mb-4">
    
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-primary">
            <div class="card-body text-center">
                <h3><?= $stats['total'] ?></h3>
                <p class="mb-0">Total Abonnements</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-success">
            <div class="card-body text-center">
                <h3><?= $stats['actifs'] ?></h3>
                <p class="mb-0">Actifs</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-danger">
            <div class="card-body text-center">
                <h3><?= $stats['expires'] ?></h3>
                <p class="mb-0">Expirés</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-warning">
            <div class="card-body text-center">
                <h3><?= $stats['annules'] ?></h3>
                <p class="mb-0">Annulés</p>
            </div>
        </div>
    </div>
    
</div>

<!-- Liste des abonnements -->
<?php if (!empty($abonnements)): ?>
    
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Membre</th>
                            <th>Type</th>
                            <th>Prix</th>
                            <th>Date début</th>
                            <th>Date fin</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($abonnements as $abo): ?>
                            <tr>
                                <!-- ID -->
                                <td><?= esc($abo['id']) ?></td>
                                
                                <!-- Membre -->
                                <td>
                                    <strong><?= esc($abo['nom']) ?> <?= esc($abo['prenom']) ?></strong><br>
                                    <small class="text-muted"><?= esc($abo['email']) ?></small>
                                </td>
                                
                                <!-- Type -->
                                <td>
                                    <span class="badge bg-info">
                                        <?= esc(ucfirst($abo['type_abonnement'])) ?>
                                    </span>
                                </td>
                                
                                <!-- Prix -->
                                <td>
                                    <strong><?= number_format($abo['prix'], 2) ?> MAD</strong>
                                </td>
                                
                                <!-- Date début -->
                                <td><?= date('d/m/Y', strtotime($abo['date_debut'])) ?></td>
                                
                                <!-- Date fin -->
                                <td>
                                    <?= date('d/m/Y', strtotime($abo['date_fin'])) ?>
                                    <?php 
                                    $jours_restants = (strtotime($abo['date_fin']) - time()) / (60 * 60 * 24);
                                    if ($jours_restants > 0 && $jours_restants <= 7): 
                                    ?>
                                        <br><small class="text-warning">
                                            <i class="bi bi-exclamation-triangle"></i>
                                            Expire dans <?= ceil($jours_restants) ?> jour(s)
                                        </small>
                                    <?php endif; ?>
                                </td>
                                
                                <!-- Statut -->
                                <td>
                                    <?php if ($abo['statut'] === 'actif'): ?>
                                        <span class="badge bg-success">Actif</span>
                                    <?php elseif ($abo['statut'] === 'expire'): ?>
                                        <span class="badge bg-danger">Expiré</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Annulé</span>
                                    <?php endif; ?>
                                </td>
                                
                                <!-- Actions -->
                                <td>
                                    <div class="btn-group" role="group">
                                        
                                        <!-- Voir -->
                                        <a href="<?= base_url('abonnements/voir/' . $abo['id']) ?>" 
                                           class="btn btn-sm btn-info" 
                                           title="Voir les détails">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        
                                        <!-- Modifier -->
                                        <a href="<?= base_url('abonnements/modifier/' . $abo['id']) ?>" 
                                           class="btn btn-sm btn-warning" 
                                           title="Modifier">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        
                                        <!-- Annuler (si actif) -->
                                        <?php if ($abo['statut'] === 'actif'): ?>
                                            <a href="<?= base_url('abonnements/annuler/' . $abo['id']) ?>" 
                                               class="btn btn-sm btn-secondary" 
                                               title="Annuler"
                                               onclick="return confirm('Annuler cet abonnement ?')">
                                                <i class="bi bi-x-circle"></i>
                                            </a>
                                        <?php endif; ?>
                                        
                                        <!-- Supprimer -->
                                        <a href="<?= base_url('abonnements/supprimer/' . $abo['id']) ?>" 
                                           class="btn btn-sm btn-danger" 
                                           title="Supprimer"
                                           onclick="return confirm('Supprimer cet abonnement ?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                        
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <p class="text-muted mt-3">
        Total : <?= count($abonnements) ?> abonnement(s)
    </p>
    
<?php else: ?>
    
    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i>
        Aucun abonnement enregistré.
        <a href="<?= base_url('abonnements/nouveau') ?>" class="alert-link">
            Créer le premier abonnement
        </a>
    </div>
    
<?php endif; ?>

<!-- Inclure le footer -->
<?= view('layout/footer') ?>