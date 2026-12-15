<?php
// $produit est fourni par la route /produit/@id
$note = max(0, min(5, (int) $produit['note']));
?>
    <!-- ***** Page Heading Start ***** -->
    <div class="page-heading" id="top">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="inner-content">
                        <h2><?= htmlspecialchars($produit['nom']) ?></h2>
                        <span><?= htmlspecialchars($produit['categorie_nom'] ?? '') ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ***** Page Heading End ***** -->

    <!-- ***** Product Area Starts ***** -->
    <section class="section" id="product">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="left-images">
                        <img src="<?= htmlspecialchars(photo_url($produit['photo'])) ?>" alt="<?= htmlspecialchars($produit['nom']) ?>">
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="right-content">
                        <h4><?= htmlspecialchars($produit['nom']) ?></h4>
                        <span class="price">$<?= number_format((float) $produit['prix'], 2, '.', '') ?></span>
                        <ul class="stars">
                            <?php for ($i = 0; $i < $note; $i++): ?>
                                <li><i class="fa fa-star"></i></li>
                            <?php endfor; ?>
                        </ul>
                        <span><?= nl2br(htmlspecialchars($produit['description'] ?? '')) ?></span>
                        <div class="quantity-content">
                            <div class="left-content">
                                <h6>No. of Orders</h6>
                            </div>
                            <div class="right-content">
                                <div class="quantity buttons_added">
                                    <input type="button" value="-" class="minus"><input type="number" step="1" min="1" max="" name="quantity" value="1" title="Qty" class="input-text qty text" size="4" pattern="" inputmode=""><input type="button" value="+" class="plus">
                                </div>
                            </div>
                        </div>
                        <div class="total">
                            <h4 id="total" data-prix="<?= (float) $produit['prix'] ?>">Total: $<?= number_format((float) $produit['prix'], 2, '.', '') ?></h4>
                            <div class="main-border-button"><a href="/categorie/<?= (int) $produit['categorie_id'] ?>">Retour</a></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ***** Product Area Ends ***** -->

    <script>
    // Le total = prix x quantité. jQuery est chargé après ce bloc (fin du layout),
    // on attend donc DOMContentLoaded. quantity.js déclenche "change" sur .qty.
    document.addEventListener('DOMContentLoaded', function () {
        var $total = jQuery('#total');
        var prix = parseFloat($total.attr('data-prix')) || 0;
        function maj() {
            var q = parseInt(jQuery('.qty').val(), 10);
            if (isNaN(q) || q < 1) { q = 1; }
            $total.text('Total: $' + (prix * q).toFixed(2));
        }
        jQuery(document).on('change input', '.qty', maj);
    });
    </script>
