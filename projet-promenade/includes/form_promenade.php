<?php
/**
 * includes/form_promenade.php
 * Formulaire partagé pour l'ajout ET la modification d'une promenade.
 *
 * Variable attendue (définie par la page appelante) :
 *   $promenade (array|null) — données existantes en mode modification, null en ajout
 *
 * Après une redirection suite à une erreur de validation (actions/enregistrer.php),
 * les anciennes valeurs saisies et les messages d'erreur sont repris depuis la session.
 */

$promenade  = $promenade ?? null;
$oldInput   = pullSession('old_input');
$errors     = pullSession('form_errors') ?? [];

// Fusionne : valeurs resaisies (priorité) > valeurs existantes en base > vide
$data = $oldInput ?? $promenade ?? [];

$isEdition = !empty($data['id']);

/** Raccourci pour récupérer une valeur de champ déjà échappée pour le HTML. */
$val = static fn (string $field, string $default = ''): string => e((string) ($data[$field] ?? $default));

/** Raccourci pour savoir si un champ est en erreur. */
$hasError = static fn (string $field): bool => isset($errors[$field]);
?>

<form method="post" action="actions/enregistrer.php" id="promenadeForm" novalidate class="card card-form shadow-sm">
    <div class="card-body p-4 p-md-5">

        <?php if ($isEdition): ?>
            <input type="hidden" name="id" value="<?= $val('id') ?>">
        <?php endif; ?>
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

        <div class="row g-4">

            <!-- Nom -->
            <div class="col-md-7">
                <label for="nom" class="form-label">Nom de la promenade <span class="text-danger">*</span></label>
                <input type="text" class="form-control <?= $hasError('nom') ? 'is-invalid' : '' ?>"
                       id="nom" name="nom" maxlength="150" required
                       placeholder="ex. Sentier des Crêtes du Salève"
                       value="<?= $val('nom') ?>">
                <div class="invalid-feedback"><?= e($errors['nom'] ?? 'Veuillez indiquer un nom.') ?></div>
            </div>

            <!-- Lieu -->
            <div class="col-md-5">
                <label for="lieu" class="form-label">Lieu / région <span class="text-danger">*</span></label>
                <input type="text" class="form-control <?= $hasError('lieu') ? 'is-invalid' : '' ?>"
                       id="lieu" name="lieu" maxlength="150" required
                       placeholder="ex. Salève, Haute-Savoie"
                       value="<?= $val('lieu') ?>">
                <div class="invalid-feedback"><?= e($errors['lieu'] ?? 'Veuillez indiquer un lieu.') ?></div>
            </div>

            <!-- Description -->
            <div class="col-12">
                <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                <textarea class="form-control <?= $hasError('description') ? 'is-invalid' : '' ?>"
                          id="description" name="description" rows="4" required
                          minlength="10" maxlength="2000"
                          placeholder="Décrivez le parcours, les points d'intérêt, les difficultés particulières..."
                ><?= $val('description') ?></textarea>
                <div class="invalid-feedback"><?= e($errors['description'] ?? 'La description doit contenir au moins 10 caractères.') ?></div>
            </div>

            <!-- Distance -->
            <div class="col-6 col-md-3">
                <label for="distance_km" class="form-label">Distance (km) <span class="text-danger">*</span></label>
                <input type="number" class="form-control <?= $hasError('distance_km') ? 'is-invalid' : '' ?>"
                       id="distance_km" name="distance_km" min="0.1" max="999.9" step="0.1" required
                       placeholder="ex. 9.5"
                       value="<?= $val('distance_km') ?>">
                <div class="invalid-feedback"><?= e($errors['distance_km'] ?? 'Distance invalide.') ?></div>
            </div>

            <!-- Durée -->
            <div class="col-6 col-md-3">
                <label for="duree_minutes" class="form-label">Durée estimée (min) <span class="text-danger">*</span></label>
                <input type="number" class="form-control <?= $hasError('duree_minutes') ? 'is-invalid' : '' ?>"
                       id="duree_minutes" name="duree_minutes" min="1" max="2000" step="1" required
                       placeholder="ex. 180"
                       value="<?= $val('duree_minutes') ?>">
                <div class="invalid-feedback"><?= e($errors['duree_minutes'] ?? 'Durée invalide.') ?></div>
                <div class="form-text">180 min = 3 h</div>
            </div>

            <!-- Dénivelé (optionnel) -->
            <div class="col-6 col-md-3">
                <label for="denivele_m" class="form-label">Dénivelé (m)</label>
                <input type="number" class="form-control <?= $hasError('denivele_m') ? 'is-invalid' : '' ?>"
                       id="denivele_m" name="denivele_m" min="0" max="9000" step="1"
                       placeholder="ex. 480"
                       value="<?= $val('denivele_m') ?>">
                <div class="invalid-feedback"><?= e($errors['denivele_m'] ?? 'Dénivelé invalide.') ?></div>
            </div>

            <!-- Date -->
            <div class="col-6 col-md-3">
                <label for="date_promenade" class="form-label">Date <span class="text-danger">*</span></label>
                <input type="date" class="form-control <?= $hasError('date_promenade') ? 'is-invalid' : '' ?>"
                       id="date_promenade" name="date_promenade" required
                       value="<?= $val('date_promenade') ?>">
                <div class="invalid-feedback"><?= e($errors['date_promenade'] ?? 'Date invalide.') ?></div>
            </div>

            <!-- Difficulté -->
            <div class="col-md-6">
                <label for="difficulte" class="form-label">Difficulté <span class="text-danger">*</span></label>
                <select class="form-select <?= $hasError('difficulte') ? 'is-invalid' : '' ?>" id="difficulte" name="difficulte" required>
                    <option value="" disabled <?= empty($data['difficulte']) ? 'selected' : '' ?>>Choisir un niveau...</option>
                    <?php foreach (DIFFICULTES as $niveau): ?>
                        <option value="<?= e($niveau) ?>" <?= ($data['difficulte'] ?? '') === $niveau ? 'selected' : '' ?>>
                            <?= e($niveau) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <div class="invalid-feedback"><?= e($errors['difficulte'] ?? 'Veuillez choisir un niveau de difficulté.') ?></div>
            </div>

            <!-- Type de parcours (optionnel) -->
            <div class="col-md-6">
                <label for="type_parcours" class="form-label">Type de parcours</label>
                <select class="form-select <?= $hasError('type_parcours') ? 'is-invalid' : '' ?>" id="type_parcours" name="type_parcours">
                    <option value="" <?= empty($data['type_parcours']) ? 'selected' : '' ?>>Non précisé</option>
                    <?php foreach (TYPES_PARCOURS as $type): ?>
                        <option value="<?= e($type) ?>" <?= ($data['type_parcours'] ?? '') === $type ? 'selected' : '' ?>>
                            <?= e($type) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <div class="invalid-feedback"><?= e($errors['type_parcours'] ?? 'Type de parcours invalide.') ?></div>
            </div>

            <!-- Photo URL + aperçu -->
            <div class="col-12">
                <label for="photo_url" class="form-label">Photo (URL)</label>
                <input type="url" class="form-control <?= $hasError('photo_url') ? 'is-invalid' : '' ?>"
                       id="photo_url" name="photo_url" maxlength="500"
                       placeholder="https://images.unsplash.com/..."
                       value="<?= $val('photo_url') ?>">
                <div class="invalid-feedback"><?= e($errors['photo_url'] ?? "L'URL de la photo n'est pas valide.") ?></div>
                <div class="form-text">Laissez vide pour utiliser une photo par défaut.</div>

                <div class="photo-preview-frame mt-3">
                    <img id="photoPreview"
                         src="<?= e(photoOrDefault($data['photo_url'] ?? null)) ?>"
                         alt="Aperçu de la photo"
                         onerror="this.src='<?= e(DEFAULT_PHOTO) ?>'">
                </div>
            </div>

        </div><!-- /.row -->

        <div class="d-flex flex-wrap gap-2 mt-4 pt-2 border-top">
            <button type="submit" class="btn btn-trail">
                <i class="bi <?= $isEdition ? 'bi-save2' : 'bi-plus-lg' ?>"></i>
                <?= $isEdition ? 'Enregistrer les modifications' : 'Ajouter la promenade' ?>
            </button>
            <a href="<?= $isEdition ? 'promenade.php?id=' . urlencode((string) $data['id']) : 'index.php' ?>" class="btn btn-outline-trail">
                Annuler
            </a>
        </div>

    </div>
</form>
