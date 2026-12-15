<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Produits</h1>
    <a class="btn btn-success" href="/admin/produits/ajout">Ajouter un produit</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Prix</th>
                    <th>Categorie</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produits as $produit): ?>
                    <tr>
                        <td><?= (int) $produit['id'] ?></td>
                        <td><?= e($produit['nom']) ?></td>
                        <td>$<?= number_format((float) $produit['prix'], 2) ?></td>
                        <td><?= e($produit['categorie_nom']) ?></td>
                        <td>
                            <a class="btn btn-sm btn-primary" href="/admin/produits/<?= (int) $produit['id'] ?>/modifier">Modifier</a>
                            <form method="post" action="/admin/produits/<?= (int) $produit['id'] ?>/supprimer" class="d-inline" onsubmit="return confirm('Supprimer ce produit ?');">
                                <button class="btn btn-sm btn-danger" type="submit">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
