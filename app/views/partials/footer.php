<footer>
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                <div class="first-item">
                    <div class="logo"><img src="/assets/images/white-logo.png" alt="Hexashop"></div>
                    <ul>
                        <li>16501 Collins Ave, Sunny Isles Beach, FL</li>
                        <li>hexashop@company.com</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4">
                <h4>Categories</h4>
                <ul>
                    <?php foreach ($categories as $categorie): ?>
                        <li><a href="/categorie/<?= (int) $categorie['id'] ?>"><?= e($categorie['nom']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="col-lg-12">
                <div class="under-footer">
                    <p>Copyright © 2026 HexaShop</p>
                </div>
            </div>
        </div>
    </div>
</footer>
