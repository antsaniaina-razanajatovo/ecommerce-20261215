<div class="page-heading" id="top">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="inner-content">
                    <h2><?= e($produit['nom']) ?></h2>
                    <span><?= e($produit['categorie_nom']) ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="section" id="product">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="left-images">
                    <?php foreach ($photos as $photo): ?>
                        <?php
                        $fichier = $photo['fichier'];
                        $imagePath = __DIR__ . '/../../public/uploads/' . $fichier;
                        $image = is_file($imagePath) ? '/uploads/' . $fichier : '/assets/images/' . $fichier;
                        ?>
                        <img src="<?= e($image) ?>" alt="<?= e($produit['nom']) ?>">
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="right-content">
                    <h4><?= e($produit['nom']) ?></h4>
                    <span class="price" id="unit-price" data-price="<?= e((string) $produit['prix']) ?>">$<?= number_format((float) $produit['prix'], 2) ?></span>
                    <ul class="stars">
                        <?php for ($i = 0; $i < (int) $produit['note']; $i++): ?>
                            <li><i class="fa fa-star"></i></li>
                        <?php endfor; ?>
                    </ul>
                    <span><?= nl2br(e($produit['description'])) ?></span>
                    <div class="quantity-content">
                        <div class="left-content"><h6>No. of Orders</h6></div>
                        <div class="right-content">
                            <div class="quantity buttons_added">
                                <input type="button" value="-" class="minus">
                                <input type="number" step="1" min="1" name="quantity" value="1" class="input-text qty text">
                                <input type="button" value="+" class="plus">
                            </div>
                        </div>
                    </div>
                    <div class="total">
                        <h4 id="product-total">Total: $<?= number_format((float) $produit['prix'], 2) ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<script src="/assets/js/quantity.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var input = document.querySelector('.qty');
    var total = document.querySelector('#product-total');
    var price = parseFloat(document.querySelector('#unit-price').dataset.price);
    if (!input || !total) return;
    function update() { total.textContent = 'Total: $' + (price * parseInt(input.value || 1)).toFixed(2); }
    input.addEventListener('input', update);
    document.querySelectorAll('.minus, .plus').forEach(function (button) {
        button.addEventListener('click', function () { setTimeout(update, 10); });
    });
});
</script>
