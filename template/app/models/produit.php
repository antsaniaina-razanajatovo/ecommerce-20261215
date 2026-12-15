<?php
function produit_par_categorie(int $id_categorie): array {
    $stmt = Flight::db()->prepare('SELECT p.*,c.nom from produit p join categorie c on c.id=p.id_categorie where p.categorie_id=? oreder by p.id');
    $stmt->execute(['id_categorie' => $id_categorie]);
    return $stmt->fetchAll();
}

function fiche_produits(int $id) : ?array {
    $stmt = Flight::db()->prepare('SELECT p.*,c.nom from produit p join categorie c on c.id=p.categorie_id where p.id=?');
    $stmt->execute(['id' => $id]);
    $produit = $stmt->fetch();
    return $produit ?: null;
}

function photos_produits(int $id_produit): array {
    $stmt = Flight::db()->prepare('SELECT fichier from photo_produit where id_produit=? order by id');
    $stmt->execute(['id_produit' => $id_produit]);
    return $stmt->fetchAll();
}

function tous_les_produits(): array {
    $stmt = Flight::db()->query('SELECT p.id,p.nom,p.prix,c.nom as categorie_nom from produit p join categorie c on c.id=p.categorie_id order by p.id');
    return $stmt->fetchAll();
}