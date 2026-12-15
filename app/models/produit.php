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

// Retourne tous les produits avec le nom de leur catégorie.
function liste_tous_les_produits(): array
{
    return Flight::db()->query(
        'SELECT produit.id, produit.nom, produit.description, produit.prix, produit.image,
                categorie.nom AS categorie
         FROM produit
         JOIN categorie ON categorie.id = produit.categorie_id
         ORDER BY produit.id DESC'
    )->fetchAll();
}

// Ajoute un produit dans la base.
function ajouter_produit(string $nom, string $description, float $prix, string $image, int $categorieId): void
{
    $requete = Flight::db()->prepare(
        'INSERT INTO produit (nom, description, prix, image, categorie_id)
         VALUES (?, ?, ?, ?, ?)'
    );

    $requete->execute([$nom, $description, $prix, $image, $categorieId]);
}
