<?php
// app/models/fiche_produit.php : lecture d'un produit pour la fiche

/** Retourne le produit (avec le nom de sa catégorie) ou null s'il n'existe pas. */
function fiche_produit($id): ?array
{
    $st = Flight::db()->prepare(
        'SELECT p.*, c.nom AS categorie_nom
         FROM produit p
         LEFT JOIN categorie c ON c.id = p.categorie_id
         WHERE p.id = ?'
    );
    $st->execute([(int) $id]);
    $produit = $st->fetch();
    return $produit ?: null;
}
