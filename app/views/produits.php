<div class="page-heading" id="top">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="inner-content">
                    <h2><?= e($categorie['nom']) ?></h2>
                    <span>Notre collection</span>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="section" id="products">
    <div class="container">
        <div class="row">
            <?php foreach ($produits as $produit): ?>
                <?php
                $imagePath = __DIR__ . '/../../public/uploads/' . $produit['photo'];
                $image = is_file($imagePath) ? '/uploads/' . $produit['photo'] : '/assets/images/' . $produit['photo'];
                ?>
                <div class="col-lg-4">
                    <div class="item">
                        <div class="thumb">
                            <div class="hover-content">
                                <ul>
                                    <li><a href="/produit/<?= (int) $produit['id'] ?>"><i class="fa fa-eye"></i></a></li>
                                    <li><a href="/produit/<?= (int) $produit['id'] ?>"><i class="fa fa-shopping-cart"></i></a></li>
                                </ul>
                            </div>
                            <img src="<?= e($image) ?>" alt="<?= e($produit['nom']) ?>">
                        </div>
                        <div class="down-content">
                            <h4><a href="/produit/<?= (int) $produit['id'] ?>"><?= e($produit['nom']) ?></a></h4>
                            <span>$<?= number_format((float) $produit['prix'], 2) ?></span>
                            <ul class="stars">
                                <?php for ($i = 0; $i < (int) $produit['note']; $i++): ?>
                                    <li><i class="fa fa-star"></i></li>
                                <?php endfor; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
            <?php if (!$produits): ?>
                <div class="col-12"><p>Aucun produit dans cette categorie.</p></div>
            <?php endif; ?>
        </div>
    </div>
</section>
