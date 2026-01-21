<?php
/**
 * Vue : Détails d'un abonnement
 */
?>

<!-- Inclure le header -->
<?= view('layout/header') ?>

<!-- En-tête avec boutons -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>
        <i class="bi bi-credit-card"></i> <?= esc($titre) ?>
    </h1>
    
    <div>
        <a href="<?= base_url('abonnements/modifier/' . $abonnement['id']) ?>" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Modifier
        </a>
        <a href="<?= base_url('abonnements') ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>
</div>

<div class="row">
    
    <!-- Colonne principale -->
    <div class="col-md-8">
        
        <!-- Informations de l'abonnement -->
        <div class="card mb-4">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Informations de l'abonnement</h5>
            </div>
            <div class="card-body">
                
                <table class="table table-borderless">
                    <tbody>
                        <tr>
                            <th width="200">ID :</th>
                            <td><?= esc($abonnement['id']) ?></td>
                        </tr>
                        <tr>
                            <th>Type :</th>
                            <td>
                                <span class="badge bg-info" style="font-size: 1rem;">
                                    <?= esc(ucfirst($abonnement['type_abonnement'])) ?>
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Prix :</th>
                            <td>
                                <strong style="font-size: 1.3rem; color: #27ae60;">
                                    <?= number_format($abonnement['prix'], 2) ?> MAD
                                </strong>
                            </td>
                        </tr>
                        <tr>
                            <th>Date de début :</th>
                            <td><?= date('d/m/Y', strtotime($abonnement['date_debut'])) ?></td>
                        </tr>
                        <tr>
                            <th>Date de fin :</th>
                            <td>
                                <?= date('d/m/Y', strtotime($abonnement['date_fin'])) ?>
                                
                                <?php 
                                $jours_restants = (strtotime($abonnement['date_fin']) - time()) / (60 * 60 * 24);
                                ?>
                                
                                <?php if ($jours_restants > 0): ?>
                                    <br><small class="text-success">
                                        <i class="bi bi-check-circle"></i>
                                        Encore <?= ceil($jours_restants) ?> jour(s)
                                    </small>
                                <?php elseif ($jours_restants <= 0 && $jours_restants > -30): ?>
                                    <br><small class="text-danger">
                                        <i class="bi bi-exclamation-triangle"></i>
                                        Expiré depuis <?= abs(floor($jours_restants)) ?> jour(s)
                                    </small>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <th>Durée :</th>
                            <td>
                                <?php
                                $date_debut = new DateTime($abonnement['date_debut']);
                                $date_fin = new DateTime($abonnement['date_fin']);
                                $duree = $date_debut->diff($date_fin);
                                echo $duree->days . ' jours';
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <th>Statut :</th>
                            <td>
                                <?php if ($abonnement['statut'] === 'actif'): ?>
                                    <span class="badge bg-success" style="font-size: 1rem;">
                                        <i class="bi bi-check-circle"></i> Actif
                                    </span>
                                <?php elseif ($abonnement['statut'] === 'expire'): ?>
                                    <span class="badge bg-danger" style="font-size: 1rem;">
                                        <i class="bi bi-x-circle"></i> Expiré
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-secondary" style="font-size: 1rem;">
                                        <i class="bi bi-dash-circle"></i> Annulé
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    </tbody>
                </table>
                
            </div>
        </div>
        
        <!-- Informations du membre -->
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Informations du membre</h5>
            </div>
            <div class="card-body">
                
                <table class="table table-borderless">
                    <tbody>
                        <tr>
                            <th width="200">Nom complet :</th>
                            <td>
                                <strong><?= esc($abonnement['nom']) ?> <?= esc($abonnement['prenom']) ?></strong>
                            </td>
                        </tr>
                        <tr>
                            <th>Email :</th>
                            <td>
                                <a href="mailto:<?= esc($abonnement['email']) ?>">
                                    <i class="bi bi-envelope"></i> <?= esc($abonnement['email']) ?>
                                </a>
                            </td>
                        </tr>
                        <tr>
                            <th>Téléphone :</th>
                            <td>
                                <?php if (!empty($abonnement['telephone'])): ?>
                                    <a href="tel:<?= esc($abonnement['telephone']) ?>">
                                        <i class="bi bi-telephone"></i> <?= esc($abonnement['telephone']) ?>
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted">Non renseigné</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    </tbody>
                </table>
                
                <div class="text-end mt-3">
                    <a href="<?= base_url('membres/voir/' . $abonnement['membre_id']) ?>" class="btn btn-sm btn-info">
                        <i class="bi bi-eye"></i> Voir la fiche du membre
                    </a>
                </div>
                
            </div>
        </div>
        
    </div>
    
    <!-- Colonne latérale -->
    <div class="col-md-4">
        
        <!-- Actions rapides -->
        <div class="card mb-3">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Actions rapides</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    
                    <a href="<?= base_url('abonnements/modifier/' . $abonnement['id']) ?>" 
                       class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Modifier
                    </a>
                    
                    <?php if ($abonnement['statut'] === 'actif'): ?>
                        <a href="<?= base_url('abonnements/annuler/' . $abonnement['id']) ?>" 
                           class="btn btn-secondary"
                           onclick="return confirm('Annuler cet abonnement ?')">
                            <i class="bi bi-x-circle"></i> Annuler
                        </a>
                    <?php endif; ?>
                    
                    <a href="<?= base_url('abonnements/supprimer/' . $abonnement['id']) ?>" 
                       class="btn btn-danger"
                       onclick="return confirm('Supprimer cet abonnement ?')">
                        <i class="bi bi-trash"></i> Supprimer
                    </a>
                    
                </div>
            </div>
        </div>
        
        <!-- Informations système -->
        <div class="card">
            <div class="card-header bg-secondary text-white">
                <h6 class="mb-0">Informations système</h6>
            </div>
            <div class="card-body">
                <small class="text-muted">
                    <strong>Créé le :</strong><br>
                    <?= date('d/m/Y à H:i', strtotime($abonnement['created_at'])) ?>
                </small>
                <hr>
                <small class="text-muted">
                    <strong>Dernière modification :</strong><br>
                    <?= date('d/m/Y à H:i', strtotime($abonnement['updated_at'])) ?>
                </small>
            </div>
        </div>
        
    </div>
    
</div>

<!-- Inclure le footer -->
<?= view('layout/footer') ?>