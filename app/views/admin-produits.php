<section class="section">
    <div class="container">
        <h2>Ajouter un produit</h2>

        <form action="/admin/produits" method="post">
            <div class="form-group">
                <label for="nom">Nom</label>
                <input class="form-control" id="nom" name="nom" type="text" required>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea class="form-control" id="description" name="description" required></textarea>
            </div>

            <div class="form-group">
                <label for="prix">Prix</label>
                <input class="form-control" id="prix" name="prix" type="number" min="0" step="0.01" required>
            </div>

            <div class="form-group">
                <label for="image">Chemin de l'image</label>
                <input class="form-control" id="image" name="image" type="text" placeholder="/assets/images/men-01.jpg" required>
            </div>

            <div class="form-group">
                <label for="categorie_id">Catégorie</label>
                <select class="form-control" id="categorie_id" name="categorie_id" required>
                    <option value="">Choisir une catégorie</option>
                    <?php foreach ($categories as $categorie): ?>
                        <option value="<?= (int) $categorie['id'] ?>">
                            <?= htmlspecialchars($categorie['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button class="btn btn-primary" type="submit">Ajouter</button>
        </form>

        <hr>

        <h2>Liste des produits</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Nom</th>
                    <th>Catégorie</th>
                    <th>Prix</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($produits)): ?>
                    <tr>
                        <td colspan="4">Aucun produit.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($produits as $produit): ?>
                        <tr>
                            <td>
                                <img src="<?= htmlspecialchars($produit['image']) ?>" alt="" width="60">
                            </td>
                            <td><?= htmlspecialchars($produit['nom']) ?></td>
                            <td><?= htmlspecialchars($produit['categorie']) ?></td>
                            <td><?= number_format((float) $produit['prix'], 2, ',', ' ') ?> €</td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
