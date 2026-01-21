<?php
/**
 * Vue : Formulaire pour ajouter un nouveau membre
 */
?>

<!-- Inclure le header -->
<?= view('layout/header') ?>

<!-- En-tête de la page -->
<div class="mb-4">
    <h1>
        <i class="bi bi-person-plus"></i> <?= esc($titre) ?>
    </h1>
</div>

<!-- Carte contenant le formulaire -->
<div class="card">
    <div class="card-body">
        
        <!-- Formulaire -->
        <!-- action = URL où envoyer les données -->
        <!-- method = POST pour envoyer des données sensibles -->
        <form action="<?= base_url('membres/creer') ?>" method="post">
            
            <!-- Token CSRF (sécurité contre les attaques) -->
            <!-- CodeIgniter vérifie automatiquement ce token -->
            <?= csrf_field() ?>
            
            <!-- Nom -->
            <div class="mb-3">
                <label for="nom" class="form-label">
                    Nom <span class="text-danger">*</span>
                </label>
                <input type="text" 
                       class="form-control <?= isset($validation) && $validation->hasError('nom') ? 'is-invalid' : '' ?>" 
                       id="nom" 
                       name="nom" 
                       value="<?= old('nom') ?>" 
                       required>
                
                <!-- Affichage de l'erreur de validation -->
                <?php if (isset($validation) && $validation->hasError('nom')): ?>
                    <div class="invalid-feedback">
                        <?= $validation->getError('nom') ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Prénom -->
            <div class="mb-3">
                <label for="prenom" class="form-label">
                    Prénom <span class="text-danger">*</span>
                </label>
                <input type="text" 
                       class="form-control <?= isset($validation) && $validation->hasError('prenom') ? 'is-invalid' : '' ?>" 
                       id="prenom" 
                       name="prenom" 
                       value="<?= old('prenom') ?>" 
                       required>
                
                <?php if (isset($validation) && $validation->hasError('prenom')): ?>
                    <div class="invalid-feedback">
                        <?= $validation->getError('prenom') ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Email -->
            <div class="mb-3">
                <label for="email" class="form-label">
                    Email <span class="text-danger">*</span>
                </label>
                <input type="email" 
                       class="form-control <?= isset($validation) && $validation->hasError('email') ? 'is-invalid' : '' ?>" 
                       id="email" 
                       name="email" 
                       value="<?= old('email') ?>" 
                       required>
                
                <?php if (isset($validation) && $validation->hasError('email')): ?>
                    <div class="invalid-feedback">
                        <?= $validation->getError('email') ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Téléphone -->
            <div class="mb-3">
                <label for="telephone" class="form-label">
                    Téléphone
                </label>
                <input type="tel" 
                       class="form-control" 
                       id="telephone" 
                       name="telephone" 
                       value="<?= old('telephone') ?>" 
                       placeholder="06 12 34 56 78">
            </div>
            
            <!-- Date de naissance -->
            <div class="mb-3">
                <label for="date_naissance" class="form-label">
                    Date de naissance
                </label>
                <input type="date" 
                       class="form-control" 
                       id="date_naissance" 
                       name="date_naissance" 
                       value="<?= old('date_naissance') ?>">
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
                <a href="<?= base_url('membres') ?>" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Annuler
                </a>
                
                <!-- Bouton Enregistrer -->
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Enregistrer
                </button>
                
            </div>
            
        </form>
        
    </div>
</div>

<!-- Inclure le footer -->
<?= view('layout/footer') ?>