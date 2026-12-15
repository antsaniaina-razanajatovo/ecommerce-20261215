<header class="header-area header-sticky">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav class="main-nav">
                    <a href="/" class="logo"><img src="/assets/images/logo.png" alt="Hexashop"></a>
                    <ul class="nav">
                        <li><a href="/">Accueil</a></li>
                        <?php foreach ($categories as $categorie): ?>
                            <li>
                                <a href="/categorie/<?= (int) $categorie['id'] ?>">
                                    <?= e($categorie['nom']) ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                        <li><a href="/admin/produits">Backoffice</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</header>
