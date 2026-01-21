<?php
/**
 * Vue : Liste des membres
 * Affiche tous les membres avec possibilité de voir, modifier, supprimer
 */
?>

<!-- Inclure le header -->
<?= view('layout/header') ?>

<!-- En-tête de la page -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>
        <i class="bi bi-people"></i> <?= esc($titre) ?>
    </h1>
    
    <!-- Bouton pour ajouter un nouveau membre -->
    <a href="<?= base_url('membres/nouveau') ?>" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Ajouter un membre
    </a>
</div>

<!-- Vérifier s'il y a des membres -->
<?php if (!empty($membres)): ?>
    
    <!-- Tableau des membres -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                            <th>Date d'inscription</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Boucle sur tous les membres -->
                        <?php foreach ($membres as $membre): ?>
                            <tr>
                                <!-- ID -->
                                <td><?= esc($membre['id']) ?></td>
                                
                                <!-- Nom -->
                                <td><?= esc($membre['nom']) ?></td>
                                
                                <!-- Prénom -->
                                <td><?= esc($membre['prenom']) ?></td>
                                
                                <!-- Email -->
                                <td>
                                    <a href="mailto:<?= esc($membre['email']) ?>">
                                        <?= esc($membre['email']) ?>
                                    </a>
                                </td>
                                
                                <!-- Téléphone -->
                                <td><?= esc($membre['telephone']) ?></td>
                                
                                <!-- Date d'inscription (formatée) -->
                                <td>
                                    <?= date('d/m/Y', strtotime($membre['date_inscription'])) ?>
                                </td>
                                
                                <!-- Statut (badge coloré) -->
                                <td>
                                    <?php if ($membre['statut'] === 'actif'): ?>
                                        <span class="badge bg-success">Actif</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Inactif</span>
                                    <?php endif; ?>
                                </td>
                                
                                <!-- Boutons d'action -->
                                <td>
                                    <div class="btn-group" role="group">
                                        
                                        <!-- Bouton Voir -->
                                        <a href="<?= base_url('membres/voir/' . $membre['id']) ?>" 
                                           class="btn btn-sm btn-info" 
                                           title="Voir les détails">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        
                                        <!-- Bouton Modifier -->
                                        <a href="<?= base_url('membres/modifier/' . $membre['id']) ?>" 
                                           class="btn btn-sm btn-warning" 
                                           title="Modifier">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        
                                        <!-- Bouton Supprimer -->
                                        <a href="<?= base_url('membres/supprimer/' . $membre['id']) ?>" 
                                           class="btn btn-sm btn-danger" 
                                           title="Supprimer"
                                           onclick="return confirm('Êtes-vous sûr de vouloir supprimer <?= esc($membre['nom']) ?> ?')">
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
    
    <!-- Nombre total de membres -->
    <p class="text-muted mt-3">
        Total : <?= count($membres) ?> membre(s)
    </p>
    
<?php else: ?>
    
    <!-- Message si aucun membre -->
    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i>
        Aucun membre enregistré. 
        <a href="<?= base_url('membres/nouveau') ?>" class="alert-link">
            Cliquez ici pour ajouter le premier membre
        </a>
    </div>
    
<?php endif; ?>

<!-- Inclure le footer -->
<?= view('layout/footer') ?>