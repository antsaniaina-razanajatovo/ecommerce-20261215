PRAGMA foreign_keys = ON;

CREATE TABLE categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
);

CREATE TABLE produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prix REAL NOT NULL,
    description TEXT NOT NULL,
    note INTEGER NOT NULL DEFAULT 5,
    photo TEXT NOT NULL,
    categorie_id INTEGER NOT NULL,
    FOREIGN KEY (categorie_id) REFERENCES categorie(id)
);

CREATE TABLE photo_produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    produit_id INTEGER NOT NULL,
    fichier TEXT NOT NULL,
    FOREIGN KEY (produit_id) REFERENCES produit(id) ON DELETE CASCADE
);

INSERT INTO categorie (nom) VALUES ('Men''s'), ('Women''s'), ('Kid''s');

INSERT INTO produit (nom, prix, description, note, photo, categorie_id) VALUES
('Classic Spring', 120.00, 'Chemise elegante pour homme.', 5, 'men-01.jpg', 1),
('Air Force 1 X', 90.00, 'Chaussures casual confortables.', 4, 'men-02.jpg', 1),
('Love Nana 20', 150.00, 'Veste tendance pour homme.', 5, 'men-03.jpg', 1),
('New Green Jacket', 75.00, 'Veste verte pour femme.', 5, 'women-01.jpg', 2),
('Classic Dress', 45.00, 'Robe classique polyvalente.', 4, 'women-02.jpg', 2),
('Spring Collection', 130.00, 'Tenue printaniere pour femme.', 5, 'women-03.jpg', 2),
('School Collection', 80.00, 'Vetement confortable pour enfant.', 5, 'kid-01.jpg', 3),
('Summer Cap', 12.00, 'Casquette d ete pour enfant.', 4, 'kid-02.jpg', 3),
('Classic Kid', 30.00, 'Tenue classique pour enfant.', 5, 'kid-03.jpg', 3);

INSERT INTO photo_produit (produit_id, fichier) VALUES
(1, 'men-01.jpg'), (1, 'men-02.jpg'),
(2, 'men-02.jpg'), (2, 'men-03.jpg'),
(3, 'men-03.jpg'), (3, 'men-01.jpg'),
(4, 'women-01.jpg'), (4, 'women-02.jpg'),
(5, 'women-02.jpg'), (5, 'women-03.jpg'),
(6, 'women-03.jpg'), (6, 'women-01.jpg'),
(7, 'kid-01.jpg'), (7, 'kid-02.jpg'),
(8, 'kid-02.jpg'), (8, 'kid-03.jpg'),
(9, 'kid-03.jpg'), (9, 'kid-01.jpg');
