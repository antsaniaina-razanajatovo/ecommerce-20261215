<div class="main-banner" id="top">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-6">
                <div class="left-content">
                    <div class="thumb">
                        <div class="inner-content">
                            <h4>We Are Hexashop</h4>
                            <span>Awesome, clean and creative clothing</span>
                        </div>
                        <img src="/assets/images/left-banner-image.jpg" alt="Hexashop">
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="right-content">
                    <div class="row">
                        <?php foreach ($categories as $index => $categorie): ?>
                            <div class="col-lg-6">
                                <div class="right-first-image">
                                    <div class="thumb">
                                        <div class="inner-content">
                                            <h4><?= e($categorie['nom']) ?></h4>
                                            <span>Discover our collection</span>
                                        </div>
                                        <div class="hover-content">
                                            <div class="inner">
                                                <h4><?= e($categorie['nom']) ?></h4>
                                                <div class="main-border-button">
                                                    <a href="/categorie/<?= (int) $categorie['id'] ?>">Voir les produits</a>
                                                </div>
                                            </div>
                                        </div>
                                        <img src="/assets/images/baner-right-image-<?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?>.jpg" alt="">
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
