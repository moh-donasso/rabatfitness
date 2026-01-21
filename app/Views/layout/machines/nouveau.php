<?php
/**
 * Vue : Formulaire pour ajouter une nouvelle machine
 */
?>

<!-- Inclure le header -->
<?= view('layout/header') ?>

<!-- En-tête de la page -->
<div class="mb-4">
    <h1>
        <i class="bi bi-plus-circle"></i> <?= esc($titre) ?>
    </h1>
</div>

<!-- Carte contenant le formulaire -->
<div class="card">
    <div class="card-body">
        
        <!-- Formulaire avec upload de fichier -->
        <!-- enctype="multipart/form-data" = nécessaire pour uploader des fichiers -->
        <form action="<?= base_url('machines/creer') ?>" method="post" enctype="multipart/form-data">
            
            <!-- Token CSRF -->
            <?= csrf_field() ?>
            
            <!-- Nom de la machine -->
            <div class="mb-3">
                <label for="nom" class="form-label">
                    Nom de la machine <span class="text-danger">*</span>
                </label>
                <input type="text" 
                       class="form-control <?= isset($validation) && $validation->hasError('nom') ? 'is-invalid' : '' ?>" 
                       id="nom" 
                       name="nom" 
                       value="<?= old('nom') ?>" 
                       placeholder="Ex: Tapis de course"
                       required>
                
                <?php if (isset($validation) && $validation->hasError('nom')): ?>
                    <div class="invalid-feedback">
                        <?= $validation->getError('nom') ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Catégorie -->
            <div class="mb-3">
                <label for="categorie" class="form-label">
                    Catégorie <span class="text-danger">*</span>
                </label>
                <select class="form-select <?= isset($validation) && $validation->hasError('categorie') ? 'is-invalid' : '' ?>" 
                        id="categorie" 
                        name="categorie" 
                        required>
                    <option value="">-- Sélectionnez une catégorie --</option>
                    <option value="cardio" <?= old('categorie') === 'cardio' ? 'selected' : '' ?>>
                        Cardio
                    </option>
                    <option value="musculation" <?= old('categorie') === 'musculation' ? 'selected' : '' ?>>
                        Musculation
                    </option>
                    <option value="poids_libres" <?= old('categorie') === 'poids_libres' ? 'selected' : '' ?>>
                        Poids libres
                    </option>
                    <option value="fonctionnel" <?= old('categorie') === 'fonctionnel' ? 'selected' : '' ?>>
                        Fonctionnel
                    </option>
                </select>
                
                <?php if (isset($validation) && $validation->hasError('categorie')): ?>
                    <div class="invalid-feedback">
                        <?= $validation->getError('categorie') ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Description -->
            <div class="mb-3">
                <label for="description" class="form-label">
                    Description
                </label>
                <textarea class="form-control" 
                          id="description" 
                          name="description" 
                          rows="4" 
                          placeholder="Décrivez la machine, son utilisation, ses avantages..."><?= old('description') ?></textarea>
                <small class="form-text text-muted">
                    Optionnel - Fournissez une description détaillée pour aider les utilisateurs
                </small>
            </div>
            
            <!-- Muscles ciblés -->
            <div class="mb-3">
                <label for="muscles_cibles" class="form-label">
                    Muscles ciblés
                </label>
                <input type="text" 
                       class="form-control" 
                       id="muscles_cibles" 
                       name="muscles_cibles" 
                       value="<?= old('muscles_cibles') ?>" 
                       placeholder="Ex: Jambes, Quadriceps, Fessiers">
                <small class="form-text text-muted">
                    Optionnel - Séparez par des virgules
                </small>
            </div>
            
            <!-- Difficulté -->
            <div class="mb-3">
                <label for="difficulte" class="form-label">
                    Niveau de difficulté
                </label>
                <select class="form-select" id="difficulte" name="difficulte">
                    <option value="">-- Sélectionnez un niveau --</option>
                    <option value="débutant" <?= old('difficulte') === 'débutant' ? 'selected' : '' ?>>
                        Débutant
                    </option>
                    <option value="intermédiaire" <?= old('difficulte') === 'intermédiaire' ? 'selected' : '' ?>>
                        Intermédiaire
                    </option>
                    <option value="avancé" <?= old('difficulte') === 'avancé' ? 'selected' : '' ?>>
                        Avancé
                    </option>
                </select>
            </div>
            
            <!-- Image -->
            <div class="mb-3">
                <label for="image" class="form-label">
                    Image de la machine
                </label>
                <input type="file" 
                       class="form-control" 
                       id="image" 
                       name="image" 
                       accept="image/*">
                <!-- accept="image/*" = accepte uniquement les images -->
                <small class="form-text text-muted">
                    Optionnel - Formats acceptés : JPG, PNG, GIF (max 2MB)
                </small>
            </div>
            
            <!-- Disponibilité -->
            <div class="mb-3">
                <div class="form-check">
                    <input class="form-check-input" 
                           type="checkbox" 
                           id="disponible" 
                           name="disponible" 
                           value="1" 
                           <?= old('disponible') ? 'checked' : 'checked' ?>>
                    <!-- checked par défaut = la machine est disponible -->
                    <label class="form-check-label" for="disponible">
                        Machine disponible
                    </label>
                </div>
                <small class="form-text text-muted">
                    Décochez si la machine est en maintenance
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
                <a href="<?= base_url('machines') ?>" class="btn btn-secondary">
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