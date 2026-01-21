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
                <label for="jour_semaine" class="form-label">Jour de la semaine</label>
                <input type="text" class="form-control" id="jour_semaine" name="jour_semaine" 
                       value="<?= esc($horaire['jour_semaine']) ?>" readonly>
            </div>
            
            <!-- Heure d'ouverture -->
            <div class="mb-3">
                <label for="heure_ouverture" class="form-label">
                    Heure d'ouverture <span class="text-danger">*</span>
                </label>
                <input type="time" class="form-control" id="heure_ouverture" name="heure_ouverture" 
                       value="<?= old('heure_ouverture', date('H:i', strtotime($horaire['heure_ouverture']))) ?>" required>
            </div>
            
            <!-- Heure de fermeture -->
            <div class="mb-3">
                <label for="heure_fermeture" class="form-label">
                    Heure de fermeture <span class="text-danger">*</span>
                </label>
                <input type="time" class="form-control" id="heure_fermeture" name="heure_fermeture" 
                       value="<?= old('heure_fermeture', date('H:i', strtotime($horaire['heure_fermeture']))) ?>" required>
            </div>
            
            <!-- Statut -->
            <div class="mb-3">
                <label for="statut" class="form-label">Statut <span class="text-danger">*</span></label>
                <select class="form-select" id="statut" name="statut" required>
                    <option value="ouvert" <?= old('statut', $horaire['statut']) === 'ouvert' ? 'selected' : '' ?>>
                        Ouvert
                    </option>
                    <option value="fermé" <?= old('statut', $horaire['statut']) === 'fermé' ? 'selected' : '' ?>>
                        Fermé
                    </option>
                </select>
            </div>
            
            <!-- Boutons -->
            <div class="d-flex justify-content-between">
                <a href="<?= base_url('horaires') ?>" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Annuler
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Enregistrer
                </button>
            </div>
            
        </form>
        
    </div>
</div>

<!-- Inclure le footer -->
<?= view('layout/footer') ?>