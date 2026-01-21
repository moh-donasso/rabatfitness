<?php
/**
 * Vue : Afficher les détails d'un membre
 */
?>

<!-- Inclure le header -->
<?= view('layout/header') ?>

<!-- En-tête avec boutons d'action -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>
        <i class="bi bi-person"></i> <?= esc($titre) ?>
    </h1>
    
    <div>
        <!-- Bouton Modifier -->
        <a href="<?= base_url('membres/modifier/' . $membre['id']) ?>" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Modifier
        </a>
        
        <!-- Bouton Retour -->
        <a href="<?= base_url('membres') ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Retour à la liste
        </a>
    </div>
</div>

<!-- Carte avec les informations du membre -->
<div class="row">
    
    <!-- Colonne principale -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Informations personnelles</h5>
            </div>
            <div class="card-body">
                
                <!-- Tableau des informations -->
                <table class="table table-borderless">
                    <tbody>
                        
                        <!-- ID -->
                        <tr>
                            <th width="200">ID :</th>
                            <td><?= esc($membre['id']) ?></td>
                        </tr>
                        
                        <!-- Nom complet -->
                        <tr>
                            <th>Nom complet :</th>
                            <td>
                                <strong>
                                    <?= esc($membre['nom']) ?> <?= esc($membre['prenom']) ?>
                                </strong>
                            </td>
                        </tr>
                        
                        <!-- Email -->
                        <tr>
                            <th>Email :</th>
                            <td>
                                <a href="mailto:<?= esc($membre['email']) ?>">
                                    <i class="bi bi-envelope"></i> <?= esc($membre['email']) ?>
                                </a>
                            </td>
                        </tr>
                        
                        <!-- Téléphone -->
                        <tr>
                            <th>Téléphone :</th>
                            <td>
                                <?php if (!empty($membre['telephone'])): ?>
                                    <a href="tel:<?= esc($membre['telephone']) ?>">
                                        <i class="bi bi-telephone"></i> <?= esc($membre['telephone']) ?>
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted">Non renseigné</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        
                        <!-- Date de naissance -->
                        <tr>
                            <th>Date de naissance :</th>
                            <td>
                                <?php if (!empty($membre['date_naissance'])): ?>
                                    <?= date('d/m/Y', strtotime($membre['date_naissance'])) ?>
                                    
                                    <!-- Calcul de l'âge -->
                                    <?php 
                                    $age = date_diff(
                                        date_create($membre['date_naissance']), 
                                        date_create('today')
                                    )->y; 
                                    ?>
                                    <span class="text-muted">(<?= $age ?> ans)</span>
                                <?php else: ?>
                                    <span class="text-muted">Non renseignée</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        
                        <!-- Date d'inscription -->
                        <tr>
                            <th>Date d'inscription :</th>
                            <td>
                                <?= date('d/m/Y', strtotime($membre['date_inscription'])) ?>
                            </td>
                        </tr>
                        
                        <!-- Statut -->
                        <tr>
                            <th>Statut :</th>
                            <td>
                                <?php if ($membre['statut'] === 'actif'): ?>
                                    <span class="badge bg-success">
                                        <i class="bi bi-check-circle"></i> Actif
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-danger">
                                        <i class="bi bi-x-circle"></i> Inactif
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        
                    </tbody>
                </table>
                
            </div>
        </div>
    </div>
    
    <!-- Colonne latérale -->
    <div class="col-md-4">
        
        <!-- Carte Actions rapides -->
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Actions rapides</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    
                    <!-- Bouton Modifier -->
                    <a href="<?= base_url('membres/modifier/' . $membre['id']) ?>" 
                       class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Modifier ce membre
                    </a>
                    
                    <!-- Bouton Supprimer -->
                    <a href="<?= base_url('membres/supprimer/' . $membre['id']) ?>" 
                       class="btn btn-danger"
                       onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce membre ?')">
                        <i class="bi bi-trash"></i> Supprimer ce membre
                    </a>
                    
                </div>
            </div>
        </div>
        
        <!-- Carte Informations système -->
        <div class="card mt-3">
            <div class="card-header bg-secondary text-white">
                <h6 class="mb-0">Informations système</h6>
            </div>
            <div class="card-body">
                <small class="text-muted">
                    <strong>Créé le :</strong><br>
                    <?= date('d/m/Y à H:i', strtotime($membre['created_at'])) ?>
                </small>
                
                <hr>
                
                <small class="text-muted">
                    <strong>Dernière modification :</strong><br>
                    <?= date('d/m/Y à H:i', strtotime($membre['updated_at'])) ?>
                </small>
            </div>
        </div>
        
    </div>
    
</div>

<!-- Inclure le footer -->
<?= view('layout/footer') ?>