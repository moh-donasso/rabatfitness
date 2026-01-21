<?php
/**
 * Vue : Formulaire pour modifier un membre existant
 */
?>

<!-- Inclure le header -->
<?= view('layout/header') ?>

<!-- En-tête de la page -->
<div class="mb-4">
    <h1>
        <i class="bi bi-pencil"></i> <?= esc($titre) ?>
    </h1>
</div>

<!-- Carte contenant le formulaire -->
<div class="card">
    <div class="card-body">
        
        <!-- Formulaire de modification -->
        <!-- action = URL pour mettre à jour -->
        <form action="<?= base_url('membres/update/' . $membre['id']) ?>" method="post">
            
            <!-- Token CSRF -->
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
                       value="<?= old('nom', $membre['nom']) ?>" 
                       required>
                
                <!-- old('nom', $membre['nom']) = 
                     1. Si formulaire soumis avec erreur : garde la valeur saisie
                     2. Sinon : affiche la valeur actuelle du membre
                -->
                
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
                       value="<?= old('prenom', $membre['prenom']) ?>" 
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
                       value="<?= old('email', $membre['email']) ?>" 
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
                       value="<?= old('telephone', $membre['telephone']) ?>" 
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
                       value="<?= old('date_naissance', $membre['date_naissance']) ?>">
            </div>
            
            <!-- Statut -->
            <div class="mb-3">
                <label for="statut" class="form-label">
                    Statut <span class="text-danger">*</span>
                </label>
                <select class="form-select" id="statut" name="statut" required>
                    <option value="actif" <?= old('statut', $membre['statut']) === 'actif' ? 'selected' : '' ?>>
                        Actif
                    </option>
                    <option value="inactif" <?= old('statut', $membre['statut']) === 'inactif' ? 'selected' : '' ?>>
                        Inactif
                    </option>
                </select>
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
                <a href="<?= base_url('membres/voir/' . $membre['id']) ?>" class="btn btn-secondary">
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