<?php

// Retourne les produits d'une catégorie.
function liste_produits_par_categorie(int $categorieId): array
{
    $requete = Flight::db()->prepare(
        'SELECT id, nom, description, prix, image
         FROM produit
         WHERE categorie_id = ?
         ORDER BY id'
    );

    $requete->execute([$categorieId]);
    return $requete->fetchAll();
}
