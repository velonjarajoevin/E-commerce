<section class="section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-heading">
                    <h2><?= htmlspecialchars($categorie['nom']) ?></h2>
                    <span>Les produits de cette catégorie</span>
                </div>
            </div>
        </div>

        <div class="row">
            <?php if (empty($produits)): ?>
                <div class="col-lg-12">
                    <p>Aucun produit dans cette catégorie.</p>
                </div>
            <?php else: ?>
                <?php foreach ($produits as $produit): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="item">
                            <div class="thumb">
                                <img
                                    src="<?= htmlspecialchars($produit['image']) ?>"
                                    alt="<?= htmlspecialchars($produit['nom']) ?>"
                                >
                            </div>
                            <div class="down-content">
                                <h4><?= htmlspecialchars($produit['nom']) ?></h4>
                                <p><?= htmlspecialchars($produit['description']) ?></p>
                                <span><?= number_format((float) $produit['prix'], 2, ',', ' ') ?> €</span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
