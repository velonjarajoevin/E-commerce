<?php
    // Retourne toutes les catégories (tableau de ['id' => .., 'nom' => ..]). 
    function liste_categories(): array
    {
        return Flight::db()->query('SELECT id, nom FROM categorie ORDER BY id')->fetchAll();
    }
