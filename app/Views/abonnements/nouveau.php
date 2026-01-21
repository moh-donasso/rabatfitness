<?php
/**
 * Vue : Formulaire pour ajouter un nouvel abonnement
 */
?>

<!-- Inclure le header -->
<?= view('layout/header') ?>

<!-- En-tête -->
<div class="mb-4">
    <h1>
        <i class="bi bi-plus-circle"></i> <?= esc($titre) ?>
    </h1>
</div>

<!-- Carte contenant le formulaire -->
<div class="card">
    <div class="card-body">
        
        <!-- Formulaire -->
        <form action="<?= base_url('abonnements/creer') ?>" method="post" id="formAbonnement">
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
                        <option value="<?= $membre['id'] ?>" <?= old('membre_id') == $membre['id'] ? 'selected' : '' ?>>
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
                    <option value="mensuel" data-prix="300" <?= old('type_abonnement') === 'mensuel' ? 'selected' : '' ?>>
                        Mensuel - 300 MAD
                    </option>
                    <option value="trimestriel" data-prix="800" <?= old('type_abonnement') === 'trimestriel' ? 'selected' : '' ?>>
                        Trimestriel (3 mois) - 800 MAD
                    </option>
                    <option value="semestriel" data-prix="1500" <?= old('type_abonnement') === 'semestriel' ? 'selected' : '' ?>>
                        Semestriel (6 mois) - 1500 MAD
                    </option>
                    <option value="annuel" data-prix="2800" <?= old('type_abonnement') === 'annuel' ? 'selected' : '' ?>>
                        Annuel (12 mois) - 2800 MAD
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
                       value="<?= old('prix') ?>" 
                       placeholder="300.00"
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
                       value="<?= old('date_debut', date('Y-m-d')) ?>" 
                       required>
                
                <?php if (isset($validation) && $validation->hasError('date_debut')): ?>
                    <div class="invalid-feedback">
                        <?= $validation->getError('date_debut') ?>
                    </div>
                <?php endif; ?>
                
                <small class="form-text text-muted">
                    La date de fin sera calculée automatiquement selon le type d'abonnement
                </small>
            </div>
            
            <!-- Note -->
            <p class="text-muted">
                <small><span class="text-danger">*</span> Champs obligatoires</small>
            </p>
            
            <!-- Boutons -->
            <div class="d-flex justify-content-between">
                <a href="<?= base_url('abonnements') ?>" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Annuler
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Enregistrer
                </button>
            </div>
            
        </form>
        
    </div>
</div>

<!-- Script pour remplir automatiquement le prix -->
<script>
document.getElementById('type_abonnement').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    const prix = selectedOption.getAttribute('data-prix');
    if (prix) {
        document.getElementById('prix').value = prix;
    }
});
</script>

<!-- Inclure le footer -->
<?= view('layout/footer') ?>
