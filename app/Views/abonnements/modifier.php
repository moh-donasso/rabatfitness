<?php
/**
 * Vue : Formulaire pour modifier un abonnement
 */
?>

<!-- Inclure le header -->
<?= view('layout/header') ?>

<!-- En-tête -->
<div class="mb-4">
    <h1>
        <i class="bi bi-pencil"></i> <?= esc($titre) ?>
    </h1>
</div>

<!-- Carte contenant le formulaire -->
<div class="card">
    <div class="card-body">
        
        <!-- Formulaire -->
        <form action="<?= base_url('abonnements/update/' . $abonnement['id']) ?>" method="post">
            <?= csrf_field() ?>
            
            <!-- Sélection du membre -->
            <div class="mb-3">
                <label for="membre_id" class="form-label">
                    Membre <span class="text-danger">*</span>
                </label>
                <select class="form-select <?= isset($validation) && $validation->hasError('membre_id') ? 'is-invalid' : '' ?>" 
                        id="membre_id" 
                        name="membre_id" 
                        required>
                    <option value="">-- Sélectionnez un membre --</option>
                    <?php foreach ($membres as $membre): ?>
                        <option value="<?= $membre['id'] ?>" 
                                <?= old('membre_id', $abonnement['membre_id']) == $membre['id'] ? 'selected' : '' ?>>
                            <?= esc($membre['nom']) ?> <?= esc($membre['prenom']) ?> - <?= esc($membre['email']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                
                <?php if (isset($validation) && $validation->hasError('membre_id')): ?>
                    <div class="invalid-feedback">
                        <?= $validation->getError('membre_id') ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Type d'abonnement -->
            <div class="mb-3">
                <label for="type_abonnement" class="form-label">
                    Type d'abonnement <span class="text-danger">*</span>
                </label>
                <select class="form-select <?= isset($validation) && $validation->hasError('type_abonnement') ? 'is-invalid' : '' ?>" 
                        id="type_abonnement" 
                        name="type_abonnement" 
                        required>
                    <option value="">-- Sélectionnez un type --</option>
                    <option value="mensuel" <?= old('type_abonnement', $abonnement['type_abonnement']) === 'mensuel' ? 'selected' : '' ?>>
                        Mensuel
                    </option>
                    <option value="trimestriel" <?= old('type_abonnement', $abonnement['type_abonnement']) === 'trimestriel' ? 'selected' : '' ?>>
                        Trimestriel (3 mois)
                    </option>
                    <option value="semestriel" <?= old('type_abonnement', $abonnement['type_abonnement']) === 'semestriel' ? 'selected' : '' ?>>
                        Semestriel (6 mois)
                    </option>
                    <option value="annuel" <?= old('type_abonnement', $abonnement['type_abonnement']) === 'annuel' ? 'selected' : '' ?>>
                        Annuel (12 mois)
                    </option>
                </select>
                
                <?php if (isset($validation) && $validation->hasError('type_abonnement')): ?>
                    <div class="invalid-feedback">
                        <?= $validation->getError('type_abonnement') ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Prix -->
            <div class="mb-3">
                <label for="prix" class="form-label">
                    Prix (MAD) <span class="text-danger">*</span>
                </label>
                <input type="number" 
                       step="0.01" 
                       class="form-control <?= isset($validation) && $validation->hasError('prix') ? 'is-invalid' : '' ?>" 
                       id="prix" 
                       name="prix" 
                       value="<?= old('prix', $abonnement['prix']) ?>" 
                       required>
                
                <?php if (isset($validation) && $validation->hasError('prix')): ?>
                    <div class="invalid-feedback">
                        <?= $validation->getError('prix') ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Date de début -->
            <div class="mb-3">
                <label for="date_debut" class="form-label">
                    Date de début <span class="text-danger">*</span>
                </label>
                <input type="date" 
                       class="form-control <?= isset($validation) && $validation->hasError('date_debut') ? 'is-invalid' : '' ?>" 
                       id="date_debut" 
                       name="date_debut" 
                       value="<?= old('date_debut', $abonnement['date_debut']) ?>" 
                       required>
                
                <?php if (isset($validation) && $validation->hasError('date_debut')): ?>
                    <div class="invalid-feedback">
                        <?= $validation->getError('date_debut') ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Date de fin -->
            <div class="mb-3">
                <label for="date_fin" class="form-label">
                    Date de fin <span class="text-danger">*</span>
                </label>
                <input type="date" 
                       class="form-control <?= isset($validation) && $validation->hasError('date_fin') ? 'is-invalid' : '' ?>" 
                       id="date_fin" 
                       name="date_fin" 
                       value="<?= old('date_fin', $abonnement['date_fin']) ?>" 
                       required>
                
                <?php if (isset($validation) && $validation->hasError('date_fin')): ?>
                    <div class="invalid-feedback">
                        <?= $validation->getError('date_fin') ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Statut -->
            <div class="mb-3">
                <label for="statut" class="form-label">
                    Statut <span class="text-danger">*</span>
                </label>
                <select class="form-select" id="statut" name="statut" required>
                    <option value="actif" <?= old('statut', $abonnement['statut']) === 'actif' ? 'selected' : '' ?>>
                        Actif
                    </option>
                    <option value="expire" <?= old('statut', $abonnement['statut']) === 'expire' ? 'selected' : '' ?>>
                        Expiré
                    </option>
                    <option value="annule" <?= old('statut', $abonnement['statut']) === 'annule' ? 'selected' : '' ?>>
                        Annulé
                    </option>
                </select>
            </div>
            
            <!-- Note -->
            <p class="text-muted">
                <small><span class="text-danger">*</span> Champs obligatoires</small>
            </p>
            
            <!-- Boutons -->
            <div class="d-flex justify-content-between">
                <a href="<?= base_url('abonnements/voir/' . $abonnement['id']) ?>" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Annuler
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Enregistrer les modifications
                </button>
            </div>
            
        </form>
        
    </div>
</div>

<!-- Inclure le footer -->
<?= view('layout/footer') ?>