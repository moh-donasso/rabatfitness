<?php
/**
 * Vue : Formulaire pour modifier les horaires d'un jour
 */
?>

<!-- Inclure le header -->
<?= view('layout/header') ?>

<!-- En-tête de la page -->
<div class="mb-4">
    <h1>
        <i class="bi bi-pencil"></i> <?= esc($titre) ?>
    </h1>
    <p class="text-muted">
        Modification des horaires pour <strong><?= esc($horaire['jour_semaine']) ?></strong>
    </p>
</div>

<!-- Carte contenant le formulaire -->
<div class="card">
    <div class="card-body">
        
        <!-- Formulaire de modification -->
        <form action="<?= base_url('horaires/update/' . $horaire['id']) ?>" method="post">
            
            <!-- Token CSRF -->
            <?= csrf_field() ?>
            
            <!-- Jour de la semaine (en lecture seule) -->
            <div class="mb-3">
                <label for="jour_semaine" class="form-label">
                    Jour de la semaine
                </label>
                <input type="text" 
                       class="form-control" 
                       id="jour_semaine" 
                       name="jour_semaine" 
                       value="<?= esc($horaire['jour_semaine']) ?>" 
                       readonly>
                <!-- readonly = champ en lecture seule, on ne peut pas le modifier -->
            </div>
            
            <!-- Heure d'ouverture -->
            <div class="mb-3">
                <label for="heure_ouverture" class="form-label">
                    Heure d'ouverture <span class="text-danger">*</span>
                </label>
                <input type="time" 
                       class="form-control <?= isset($validation) && $validation->hasError('heure_ouverture') ? 'is-invalid' : '' ?>" 
                       id="heure_ouverture" 
                       name="heure_ouverture" 
                       value="<?= old('heure_ouverture', date('H:i', strtotime($horaire['heure_ouverture']))) ?>" 
                       required>
                
                <!-- type="time" affiche un sélecteur d'heure dans le navigateur -->
                
                <?php if (isset($validation) && $validation->hasError('heure_ouverture')): ?>
                    <div class="invalid-feedback">
                        <?= $validation->getError('heure_ouverture') ?>
                    </div>
                <?php endif; ?>
                
                <small class="form-text text-muted">
                    Format : HH:MM (ex: 06:00)
                </small>
            </div>
            
            <!-- Heure de fermeture -->
            <div class="mb-3">
                <label for="heure_fermeture" class="form-label">
                    Heure de fermeture <span class="text-danger">*</span>
                </label>
                <input type="time" 
                       class="form-control <?= isset($validation) && $validation->hasError('heure_fermeture') ? 'is-invalid' : '' ?>" 
                       id="heure_fermeture" 
                       name="heure_fermeture" 
                       value="<?= old('heure_fermeture', date('H:i', strtotime($horaire['heure_fermeture']))) ?>" 
                       required>
                
                <?php if (isset($validation) && $validation->hasError('heure_fermeture')): ?>
                    <div class="invalid-feedback">
                        <?= $validation->getError('heure_fermeture') ?>
                    </div>
                <?php endif; ?>
                
                <small class="form-text text-muted">
                    Format : HH:MM (ex: 22:00)
                </small>
            </div>
            
            <!-- Statut -->
            <div class="mb-3">
                <label for="statut" class="form-label">
                    Statut <span class="text-danger">*</span>
                </label>
                <select class="form-select" id="statut" name="statut" required>
                    <option value="ouvert" <?= old('statut', $horaire['statut']) === 'ouvert' ? 'selected' : '' ?>>
                        Ouvert
                    </option>
                    <option value="fermé" <?= old('statut', $horaire['statut']) === 'fermé' ? 'selected' : '' ?>>
                        Fermé
                    </option>
                </select>
                
                <small class="form-text text-muted">
                    Marquez "Fermé" pour fermer exceptionnellement la salle ce jour-là
                </small>
            </div>
            
            <!-- Note d'information -->
            <p class="text-muted">
                <small>
                    <span class="text-danger">*</span> Champs obligatoires
                </small>
            </p>
            
            <!-- Boutons -->
            <div class="d-flex justify-content-between">
                
                <!-- Bouton Annuler -->
                <a href="<?= base_url('horaires') ?>" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Annuler
                </a>
                
                <!-- Bouton Enregistrer -->
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Enregistrer les modifications
                </button>
                
            </div>
            
        </form>
        
    </div>
</div>

<!-- Inclure le footer -->
<?= view('layout/footer') ?>