<?php
    // Retourne toutes les catégories (tableau de ['id' => .., 'nom' => ..]). 
    function liste_categories(): array
    {
        return Flight::db()->query('SELECT id, nom FROM categorie ORDER BY id')->fetchAll();
    }

    // Retourne une catégorie à partir de son identifiant.
    function categorie_par_id(int $id): ?array
    {
        $requete = Flight::db()->prepare('SELECT id, nom FROM categorie WHERE id = ?');
        $requete->execute([$id]);

        $categorie = $requete->fetch();
        return $categorie ?: null;
    }
