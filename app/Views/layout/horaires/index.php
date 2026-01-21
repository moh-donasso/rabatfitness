<?php
/**
 * Vue : Affichage des horaires d'ouverture de la salle
 */
?>

<!-- Inclure le header -->
<?= view('layout/header') ?>

<!-- En-tête de la page -->
<div class="mb-4">
    <h1>
        <i class="bi bi-clock"></i> <?= esc($titre) ?>
    </h1>
</div>

<!-- Carte avec les horaires -->
<div class="card">
    <div class="card-body">
        
        <!-- Vérifier s'il y a des horaires -->
        <?php if (!empty($horaires)): ?>
            
            <!-- Tableau des horaires -->
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th width="200">Jour</th>
                            <th>Heure d'ouverture</th>
                            <th>Heure de fermeture</th>
                            <th>Statut</th>
                            <th width="150">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        
                        <!-- Boucle sur tous les horaires -->
                        <?php foreach ($horaires as $horaire): ?>
                            <tr>
                                <!-- Jour de la semaine -->
                                <td>
                                    <strong><?= esc($horaire['jour_semaine']) ?></strong>
                                </td>
                                
                                <!-- Heure d'ouverture (format 24h converti en format lisible) -->
                                <td>
                                    <i class="bi bi-box-arrow-in-right text-success"></i>
                                    <?= date('H:i', strtotime($horaire['heure_ouverture'])) ?>
                                </td>
                                
                                <!-- Heure de fermeture -->
                                <td>
                                    <i class="bi bi-box-arrow-right text-danger"></i>
                                    <?= date('H:i', strtotime($horaire['heure_fermeture'])) ?>
                                </td>
                                
                                <!-- Statut (Ouvert / Fermé) -->
                                <td>
                                    <?php if ($horaire['statut'] === 'ouvert'): ?>
                                        <span class="badge bg-success">
                                            <i class="bi bi-unlock"></i> Ouvert
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">
                                            <i class="bi bi-lock"></i> Fermé
                                        </span>
                                    <?php endif; ?>
                                </td>
                                
                                <!-- Boutons d'action -->
                                <td>
                                    <div class="btn-group" role="group">
                                        
                                        <!-- Bouton Modifier -->
                                        <a href="<?= base_url('horaires/modifier/' . $horaire['id']) ?>" 
                                           class="btn btn-sm btn-warning" 
                                           title="Modifier les horaires">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        
                                        <!-- Bouton Toggle Statut (Ouvrir/Fermer) -->
                                        <a href="<?= base_url('horaires/toggleStatut/' . $horaire['id']) ?>" 
                                           class="btn btn-sm btn-info" 
                                           title="Changer le statut">
                                            <?php if ($horaire['statut'] === 'ouvert'): ?>
                                                <i class="bi bi-lock"></i>
                                            <?php else: ?>
                                                <i class="bi bi-unlock"></i>
                                            <?php endif; ?>
                                        </a>
                                        
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        
                    </tbody>
                </table>
            </div>
            
            <!-- Informations supplémentaires -->
            <div class="mt-4 p-3 bg-light rounded">
                <h5><i class="bi bi-info-circle"></i> Informations</h5>
                <ul class="mb-0">
                    <li>
                        <strong>Ouvert</strong> : La salle est accessible aux membres
                    </li>
                    <li>
                        <strong>Fermé</strong> : La salle est fermée exceptionnellement (maintenance, jour férié, etc.)
                    </li>
                    <li>
                        Cliquez sur <i class="bi bi-pencil text-warning"></i> pour modifier les horaires
                    </li>
                    <li>
                        Cliquez sur <i class="bi bi-lock text-info"></i> ou <i class="bi bi-unlock text-info"></i> pour changer rapidement le statut
                    </li>
                </ul>
            </div>
            
        <?php else: ?>
            
            <!-- Message si aucun horaire -->
            <div class="alert alert-warning">
                <i class="bi bi-exclamation-triangle"></i>
                Aucun horaire configuré. Veuillez contacter l'administrateur.
            </div>
            
        <?php endif; ?>
        
    </div>
</div>

<!-- Inclure le footer -->
<?= view('layout/footer') ?>