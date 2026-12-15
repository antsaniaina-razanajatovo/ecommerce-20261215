<div class="d-flex justify-content-between align-items-center mb-3">
    <h1><?= $produit ? 'Modifier le produit' : 'Ajouter un produit' ?></h1>
    <a class="btn btn-secondary" href="/admin/produits">Retour</a>
</div>

<?php if ($errors): ?>
    <div class="alert alert-danger">
        <?php foreach ($errors as $error): ?><div><?= e($error) ?></div><?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <form method="post" action="<?= e($action) ?>" enctype="multipart/form-data">
            <div class="form-group">
                <label for="nom">Nom</label>
                <input id="nom" name="nom" class="form-control" value="<?= e((string) ($values['nom'] ?? '')) ?>" required>
            </div>
            <div class="form-group">
                <label for="prix">Prix</label>
                <input id="prix" name="prix" type="number" step="0.01" min="0.01" class="form-control" value="<?= e((string) ($values['prix'] ?? '')) ?>" required>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" class="form-control"><?= e((string) ($values['description'] ?? '')) ?></textarea>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="note">Note (1 a 5)</label>
                    <input id="note" name="note" type="number" min="1" max="5" class="form-control" value="<?= e((string) ($values['note'] ?? 5)) ?>">
                </div>
                <div class="form-group col-md-6">
                    <label for="categorie_id">Categorie</label>
                    <select id="categorie_id" name="categorie_id" class="form-control">
                        <?php foreach ($categories as $categorie): ?>
                            <option value="<?= (int) $categorie['id'] ?>" <?= ((int) ($values['categorie_id'] ?? 0) === (int) $categorie['id']) ? 'selected' : '' ?>>
                                <?= e($categorie['nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label for="photos">Photos<?= $produit ? ' (ajouter des photos)' : ' (plusieurs photos)' ?></label>
                <input id="photos" name="photos[]" type="file" accept="image/jpeg,image/png,image/webp" multiple <?= $produit ? '' : 'required' ?>>
            </div>
            <button class="btn btn-primary" type="submit"><?= $produit ? 'Enregistrer' : 'Ajouter' ?></button>
        </form>
    </div>
</div>
