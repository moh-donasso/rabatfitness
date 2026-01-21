<?php
/**
 * Vue : Formulaire pour modifier une machine existante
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
        
        <!-- Formulaire de modification avec upload de fichier -->
        <form action="<?= base_url('machines/update/' . $machine['id']) ?>" method="post" enctype="multipart/form-data">
            
            <!-- Token CSRF -->
            <?= csrf_field() ?>
            
            <!-- Afficher l'image actuelle si elle existe -->
            <?php if (!empty($machine['image'])): ?>
                <div class="mb-3">
                    <label class="form-label">Image actuelle</label>
                    <div>
                        <img src="<?= base_url('uploads/machines/' . $machine['image']) ?>" 
                             alt="<?= esc($machine['nom']) ?>" 
                             class="img-thumbnail" 
                             style="max-height: 200px;">
                    </div>
                    <small class="form-text text-muted">
                        Téléchargez une nouvelle image pour remplacer celle-ci
                    </small>
                </div>
            <?php endif; ?>
            
            <!-- Nom de la machine -->
            <div class="mb-3">
                <label for="nom" class="form-label">
                    Nom de la machine <span class="text-danger">*</span>
                </label>
                <input type="text" 
                       class="form-control <?= isset($validation) && $validation->hasError('nom') ? 'is-invalid' : '' ?>" 
                       id="nom" 
                       name="nom" 
                       value="<?= old('nom', $machine['nom']) ?>" 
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
                    <option value="cardio" <?= old('categorie', $machine['categorie']) === 'cardio' ? 'selected' : '' ?>>
                        Cardio
                    </option>
                    <option value="musculation" <?= old('categorie', $machine['categorie']) === 'musculation' ? 'selected' : '' ?>>
                        Musculation
                    </option>
                    <option value="poids_libres" <?= old('categorie', $machine['categorie']) === 'poids_libres' ? 'selected' : '' ?>>
                        Poids libres
                    </option>
                    <option value="fonctionnel" <?= old('categorie', $machine['categorie']) === 'fonctionnel' ? 'selected' : '' ?>>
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
                          rows="4"><?= old('description', $machine['description']) ?></textarea>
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
                       value="<?= old('muscles_cibles', $machine['muscles_cibles']) ?>" 
                       placeholder="Ex: Jambes, Quadriceps, Fessiers">
            </div>
            
            <!-- Difficulté -->
            <div class="mb-3">
                <label for="difficulte" class="form-label">
                    Niveau de difficulté
                </label>
                <select class="form-select" id="difficulte" name="difficulte">
                    <option value="">-- Sélectionnez un niveau --</option>
                    <option value="débutant" <?= old('difficulte', $machine['difficulte']) === 'débutant' ? 'selected' : '' ?>>
                        Débutant
                    </option>
                    <option value="intermédiaire" <?= old('difficulte', $machine['difficulte']) === 'intermédiaire' ? 'selected' : '' ?>>
                        Intermédiaire
                    </option>
                    <option value="avancé" <?= old('difficulte', $machine['difficulte']) === 'avancé' ? 'selected' : '' ?>>
                        Avancé
                    </option>
                </select>
            </div>
            
            <!-- Nouvelle image (optionnelle) -->
            <div class="mb-3">
                <label for="image" class="form-label">
                    Nouvelle image (optionnel)
                </label>
                <input type="file" 
                       class="form-control" 
                       id="image" 
                       name="image" 
                       accept="image/*">
                <small class="form-text text-muted">
                    Laissez vide pour conserver l'image actuelle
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
                           <?= old('disponible', $machine['disponible']) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="disponible">
                        Machine disponible
                    </label>
                </div>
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
                <a href="<?= base_url('machines/voir/' . $machine['id']) ?>" class="btn btn-secondary">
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