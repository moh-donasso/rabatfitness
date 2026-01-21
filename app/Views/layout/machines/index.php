<?php
/**
 * Vue : Liste des machines de la salle de sport
 * Affiche toutes les machines avec possibilité de filtrer par catégorie
 */
?>

<!-- Inclure le header -->
<?= view('layout/header') ?>

<!-- En-tête avec bouton d'ajout -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>
        <i class="bi bi-gear"></i> <?= esc($titre) ?>
    </h1>
    
    <!-- Bouton Ajouter -->
    <a href="<?= base_url('machines/nouveau') ?>" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Ajouter une machine
    </a>
</div>

<!-- Filtres par catégorie -->
<div class="card mb-4">
    <div class="card-body">
        <h5 class="card-title">Filtrer par catégorie</h5>
        
        <div class="btn-group" role="group">
            
            <!-- Bouton Toutes les catégories -->
            <a href="<?= base_url('machines') ?>" 
               class="btn btn-outline-primary <?= empty($categorieActive) ? 'active' : '' ?>">
                Toutes
            </a>
            
            <!-- Bouton Cardio -->
            <a href="<?= base_url('machines?categorie=cardio') ?>" 
               class="btn btn-outline-primary <?= $categorieActive === 'cardio' ? 'active' : '' ?>">
                <i class="bi bi-heart-pulse"></i> Cardio
            </a>
            
            <!-- Bouton Musculation -->
            <a href="<?= base_url('machines?categorie=musculation') ?>" 
               class="btn btn-outline-primary <?= $categorieActive === 'musculation' ? 'active' : '' ?>">
                <i class="bi bi-diagram-3"></i> Musculation
            </a>
            
            <!-- Bouton Poids libres -->
            <a href="<?= base_url('machines?categorie=poids_libres') ?>" 
               class="btn btn-outline-primary <?= $categorieActive === 'poids_libres' ? 'active' : '' ?>">
                <i class="bi bi-braces"></i> Poids libres
            </a>
            
            <!-- Bouton Fonctionnel -->
            <a href="<?= base_url('machines?categorie=fonctionnel') ?>" 
               class="btn btn-outline-primary <?= $categorieActive === 'fonctionnel' ? 'active' : '' ?>">
                <i class="bi bi-circle"></i> Fonctionnel
            </a>
            
        </div>
    </div>
</div>

<!-- Liste des machines -->
<?php if (!empty($machines)): ?>
    
    <!-- Affichage en grille (cartes) -->
    <div class="row">
        
        <!-- Boucle sur toutes les machines -->
        <?php foreach ($machines as $machine): ?>
            
            <!-- Chaque machine dans une colonne -->
            <div class="col-md-6 col-lg-4 mb-4">
                
                <!-- Carte de la machine -->
                <div class="card h-100">
                    
                    <!-- Image de la machine (si elle existe) -->
                    <?php if (!empty($machine['image'])): ?>
                        <img src="<?= base_url('uploads/machines/' . $machine['image']) ?>" 
                             class="card-img-top" 
                             alt="<?= esc($machine['nom']) ?>"
                             style="height: 200px; object-fit: cover;">
                    <?php else: ?>
                        <!-- Image par défaut si pas d'image -->
                        <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" 
                             style="height: 200px;">
                            <i class="bi bi-image text-white" style="font-size: 3rem;"></i>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Corps de la carte -->
                    <div class="card-body">
                        
                        <!-- Nom de la machine -->
                        <h5 class="card-title">
                            <?= esc($machine['nom']) ?>
                        </h5>
                        
                        <!-- Badges (catégorie, difficulté, disponibilité) -->
                        <div class="mb-2">
                            
                            <!-- Badge Catégorie -->
                            <span class="badge bg-primary">
                                <?php
                                // Afficher le nom de la catégorie en français
                                $categories = [
                                    'cardio' => 'Cardio',
                                    'musculation' => 'Musculation',
                                    'poids_libres' => 'Poids libres',
                                    'fonctionnel' => 'Fonctionnel'
                                ];
                                echo $categories[$machine['categorie']] ?? $machine['categorie'];
                                ?>
                            </span>
                            
                            <!-- Badge Difficulté -->
                            <?php if (!empty($machine['difficulte'])): ?>
                                <span class="badge bg-secondary">
                                    <?= esc(ucfirst($machine['difficulte'])) ?>
                                </span>
                            <?php endif; ?>
                            
                            <!-- Badge Disponibilité -->
                            <?php if ($machine['disponible']): ?>
                                <span class="badge bg-success">
                                    <i class="bi bi-check-circle"></i> Disponible
                                </span>
                            <?php else: ?>
                                <span class="badge bg-danger">
                                    <i class="bi bi-exclamation-triangle"></i> Maintenance
                                </span>
                            <?php endif; ?>
                            
                        </div>
                        
                        <!-- Description (tronquée) -->
                        <?php if (!empty($machine['description'])): ?>
                            <p class="card-text text-muted">
                                <?php 
                                // Afficher les 100 premiers caractères
                                $description = $machine['description'];
                                echo esc(strlen($description) > 100 ? substr($description, 0, 100) . '...' : $description);
                                ?>
                            </p>
                        <?php endif; ?>
                        
                        <!-- Muscles ciblés -->
                        <?php if (!empty($machine['muscles_cibles'])): ?>
                            <p class="card-text">
                                <small class="text-muted">
                                    <i class="bi bi-bullseye"></i>
                                    <?= esc($machine['muscles_cibles']) ?>
                                </small>
                            </p>
                        <?php endif; ?>
                        
                    </div>
                    
                    <!-- Pied de carte avec boutons -->
                    <div class="card-footer bg-white">
                        <div class="d-flex justify-content-between">
                            
                            <!-- Bouton Voir -->
                            <a href="<?= base_url('machines/voir/' . $machine['id']) ?>" 
                               class="btn btn-sm btn-info">
                                <i class="bi bi-eye"></i> Voir
                            </a>
                            
                            <!-- Bouton Modifier -->
                            <a href="<?= base_url('machines/modifier/' . $machine['id']) ?>" 
                               class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i> Modifier
                            </a>
                            
                            <!-- Bouton Supprimer -->
                            <a href="<?= base_url('machines/supprimer/' . $machine['id']) ?>" 
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Supprimer <?= esc($machine['nom']) ?> ?')">
                                <i class="bi bi-trash"></i>
                            </a>
                            
                        </div>
                    </div>
                    
                </div>
            </div>
            
        <?php endforeach; ?>
        
    </div>
    
    <!-- Nombre total de machines -->
    <p class="text-muted mt-3">
        Total : <?= count($machines) ?> machine(s)
    </p>
    
<?php else: ?>
    
    <!-- Message si aucune machine -->
    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i>
        Aucune machine trouvée
        <?php if (!empty($categorieActive)): ?>
            dans la catégorie <strong><?= esc($categorieActive) ?></strong>
        <?php endif; ?>.
        <a href="<?= base_url('machines/nouveau') ?>" class="alert-link">
            Cliquez ici pour ajouter une machine
        </a>
    </div>
    
<?php endif; ?>

<!-- Inclure le footer -->
<?= view('layout/footer') ?>