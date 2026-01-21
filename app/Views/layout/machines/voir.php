<?php
/**
 * Vue : Afficher les détails complets d'une machine
 */
?>

<!-- Inclure le header -->
<?= view('layout/header') ?>

<!-- En-tête avec boutons d'action -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>
        <i class="bi bi-gear"></i> <?= esc($titre) ?>
    </h1>
    
    <div>
        <!-- Bouton Modifier -->
        <a href="<?= base_url('machines/modifier/' . $machine['id']) ?>" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Modifier
        </a>
        
        <!-- Bouton Retour -->
        <a href="<?= base_url('machines') ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Retour à la liste
        </a>
    </div>
</div>

<div class="row">
    
    <!-- Colonne principale -->
    <div class="col-md-8">
        
        <!-- Carte avec l'image -->
        <?php if (!empty($machine['image'])): ?>
            <div class="card mb-4">
                <img src="<?= base_url('uploads/machines/' . $machine['image']) ?>" 
                     class="card-img-top" 
                     alt="<?= esc($machine['nom']) ?>"
                     style="max-height: 400px; object-fit: contain;">
            </div>
        <?php endif; ?>
        
        <!-- Carte avec les informations -->
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Informations détaillées</h5>
            </div>
            <div class="card-body">
                
                <!-- Tableau des informations -->
                <table class="table table-borderless">
                    <tbody>
                        
                        <!-- ID -->
                        <tr>
                            <th width="200">ID :</th>
                            <td><?= esc($machine['id']) ?></td>
                        </tr>
                        
                        <!-- Nom -->
                        <tr>
                            <th>Nom :</th>
                            <td><strong><?= esc($machine['nom']) ?></strong></td>
                        </tr>
                        
                        <!-- Catégorie -->
                        <tr>
                            <th>Catégorie :</th>
                            <td>
                                <span class="badge bg-primary">
                                    <?php
                                    $categories = [
                                        'cardio' => 'Cardio',
                                        'musculation' => 'Musculation',
                                        'poids_libres' => 'Poids libres',
                                        'fonctionnel' => 'Fonctionnel'
                                    ];
                                    echo $categories[$machine['categorie']] ?? $machine['categorie'];
                                    ?>
                                </span>
                            </td>
                        </tr>
                        
                        <!-- Difficulté -->
                        <tr>
                            <th>Difficulté :</th>
                            <td>
                                <?php if (!empty($machine['difficulte'])): ?>
                                    <span class="badge bg-secondary">
                                        <?= esc(ucfirst($machine['difficulte'])) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted">Non spécifiée</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        
                        <!-- Muscles ciblés -->
                        <tr>
                            <th>Muscles ciblés :</th>
                            <td>
                                <?php if (!empty($machine['muscles_cibles'])): ?>
                                    <i class="bi bi-bullseye text-primary"></i>
                                    <?= esc($machine['muscles_cibles']) ?>
                                <?php else: ?>
                                    <span class="text-muted">Non spécifié</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        
                        <!-- Disponibilité -->
                        <tr>
                            <th>Disponibilité :</th>
                            <td>
                                <?php if ($machine['disponible']): ?>
                                    <span class="badge bg-success">
                                        <i class="bi bi-check-circle"></i> Disponible
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-danger">
                                        <i class="bi bi-exclamation-triangle"></i> En maintenance
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        
                    </tbody>
                </table>
                
                <!-- Description complète -->
                <?php if (!empty($machine['description'])): ?>
                    <hr>
                    <h6><i class="bi bi-info-circle"></i> Description</h6>
                    <p class="text-justify">
                        <?= nl2br(esc($machine['description'])) ?>
                    </p>
                    <!-- nl2br() convertit les retours à la ligne en <br> -->
                <?php endif; ?>
                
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
                    <a href="<?= base_url('machines/modifier/' . $machine['id']) ?>" 
                       class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Modifier cette machine
                    </a>
                    
                    <!-- Bouton Toggle Disponibilité -->
                    <a href="<?= base_url('machines/toggleDisponibilite/' . $machine['id']) ?>" 
                       class="btn btn-info">
                        <?php if ($machine['disponible']): ?>
                            <i class="bi bi-exclamation-triangle"></i> Marquer en maintenance
                        <?php else: ?>
                            <i class="bi bi-check-circle"></i> Marquer disponible
                        <?php endif; ?>
                    </a>
                    
                    <!-- Bouton Supprimer -->
                    <a href="<?= base_url('machines/supprimer/' . $machine['id']) ?>" 
                       class="btn btn-danger"
                       onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette machine ?')">
                        <i class="bi bi-trash"></i> Supprimer cette machine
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
                    <strong>Créée le :</strong><br>
                    <?= date('d/m/Y à H:i', strtotime($machine['created_at'])) ?>
                </small>
                
                <hr>
                
                <small class="text-muted">
                    <strong>Dernière modification :</strong><br>
                    <?= date('d/m/Y à H:i', strtotime($machine['updated_at'])) ?>
                </small>
            </div>
        </div>
        
    </div>
    
</div>

<!-- Inclure le footer -->
<?= view('layout/footer') ?>