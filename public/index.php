<?php
// public/index.php : point d'entrée unique

require __DIR__ . '/../vendor/autoload.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');

Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

// Modèles (fonctions d'accès à la base)
foreach (glob(__DIR__ . '/../app/models/*.php') as $modele) {
    require_once $modele;
}

/**
 * Rend une page complète : header + contenu + footer injectés dans layout.php.
 * Les variables $titre et $categories sont toujours disponibles.
 */
function page(string $vue, array $donnees = []): void
{
    // Étape 1 : liste_categories() (app/models/categorie.php) alimentera le menu
    $categories = function_exists('liste_categories') ? liste_categories() : [];

    Flight::render('partials/header', ['categories' => $categories], 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $donnees['titre'] ?? 'Boutique']);
}

Flight::route('/', function () {
    page('home', ['titre' => 'Accueil']);
});

Flight::route('/categorie/@id', function ($id) {
    $categorieId = (int) $id;
    $categorie = categorie_par_id($categorieId);

    if (!$categorie) {
        Flight::notFound();
        return;
    }

    page('produits', [
        'titre' => $categorie['nom'],
        'categorie' => $categorie,
        'produits' => liste_produits_par_categorie($categorieId)
    ]);
});

Flight::route('GET /admin/produits', function () {
    page('admin-produits', [
        'titre' => 'Gestion des produits',
        'categories' => liste_categories(),
        'produits' => liste_tous_les_produits()
    ]);
});

Flight::route('POST /admin/produits', function () {
    $nom = trim($_POST['nom'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $prix = $_POST['prix'] ?? '';
    $image = trim($_POST['image'] ?? '');
    $categorieId = (int) ($_POST['categorie_id'] ?? 0);

    if ($nom !== '' && $description !== '' && is_numeric($prix) && $image !== '' && $categorieId > 0) {
        ajouter_produit($nom, $description, (float) $prix, $image, $categorieId);
    }

    Flight::redirect('/admin/produits');
});

Flight::start();
