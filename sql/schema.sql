-- Création de la base : sqlite3 data/shop.db < sql/schema.sql

PRAGMA foreign_keys = ON;

DROP TABLE IF EXISTS produit;
DROP TABLE IF EXISTS categorie;

CREATE TABLE categorie (
    id  INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
);

INSERT INTO categorie (nom) VALUES ('Men''s'), ('Women''s'), ('Kid''s');

CREATE TABLE produit (
    id           INTEGER PRIMARY KEY AUTOINCREMENT,
    nom          TEXT NOT NULL,
    description  TEXT NOT NULL,
    prix         REAL NOT NULL,
    image        TEXT NOT NULL,
    categorie_id INTEGER NOT NULL,
    FOREIGN KEY (categorie_id) REFERENCES categorie(id)
);

INSERT INTO produit (nom, description, prix, image, categorie_id) VALUES
    ('T-shirt classique', 'Un t-shirt simple et confortable.', 19.90, '/assets/images/men-01.jpg', 1),
    ('Baskets sport', 'Des baskets légères pour tous les jours.', 49.90, '/assets/images/men-02.jpg', 1),
    ('Robe légère', 'Une robe agréable à porter.', 39.90, '/assets/images/women-01.jpg', 2),
    ('Pull doux', 'Un pull doux et facile à assortir.', 34.90, '/assets/images/women-02.jpg', 2),
    ('T-shirt enfant', 'Un t-shirt confortable pour enfant.', 14.90, '/assets/images/kid-01.jpg', 3),
    ('Veste enfant', 'Une veste légère pour enfant.', 29.90, '/assets/images/kid-02.jpg', 3);
