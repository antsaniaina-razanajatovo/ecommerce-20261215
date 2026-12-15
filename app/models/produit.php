<?php

function produits_par_categorie(int $idCategorie): array
{
    $stmt = Flight::db()->prepare(
        'SELECT p.*, c.nom AS categorie_nom
         FROM produit p
         JOIN categorie c ON c.id = p.categorie_id
         WHERE p.categorie_id = ?
         ORDER BY p.id'
    );
    $stmt->execute([$idCategorie]);
    return $stmt->fetchAll();
}

function fiche_produit(int $id): ?array
{
    $stmt = Flight::db()->prepare(
        'SELECT p.*, c.nom AS categorie_nom
         FROM produit p
         JOIN categorie c ON c.id = p.categorie_id
         WHERE p.id = ?'
    );
    $stmt->execute([$id]);
    $produit = $stmt->fetch();
    return $produit ?: null;
}

function photos_produit(int $id): array
{
    $stmt = Flight::db()->prepare(
        'SELECT fichier FROM photo_produit WHERE produit_id = ? ORDER BY id'
    );
    $stmt->execute([$id]);
    return $stmt->fetchAll();
}

function tous_les_produits(): array
{
    $stmt = Flight::db()->query(
        'SELECT p.id, p.nom, p.prix, c.nom AS categorie_nom
         FROM produit p JOIN categorie c ON c.id = p.categorie_id
         ORDER BY p.id'
    );
    return $stmt->fetchAll();
}
