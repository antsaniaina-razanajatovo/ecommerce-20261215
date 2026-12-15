<?php

require __DIR__ . '/../vendor/autoload.php';

require __DIR__ . '/../app/models/categorie.php';
require __DIR__ . '/../app/models/produit.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');

Flight::register('db', PDO::class, ['sqlite:' . __DIR__ . '/../data/shop.db'], function (PDO $pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function page(string $vue, array $donnees = []): void
{
    $donnees['categories'] = liste_categories();
    Flight::render('partials/header', $donnees, 'header');
    Flight::render('partials/footer', $donnees, 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', array_merge($donnees, [
        'titre' => $donnees['titre'] ?? 'Hexashop',
    ]));
}

Flight::map('error', function (Throwable $exception) {
    http_response_code(500);
    echo '<h1>Erreur interne</h1>';
    echo '<pre>' . e($exception->getMessage()) . '</pre>';
});

Flight::route('/', function () {
    page('home', ['titre' => 'Accueil']);
});

Flight::route('/categorie/@id:[0-9]+', function (string $id) {
    $produits = produits_par_categorie((int) $id);
    $categorie = null;
    foreach (liste_categories() as $item) {
        if ((int) $item['id'] === (int) $id) {
            $categorie = $item;
            break;
        }
    }
    if (!$categorie) {
        Flight::notFound();
        return;
    }
    page('produits', [
        'titre' => $categorie['nom'],
        'categorie' => $categorie,
        'produits' => $produits,
    ]);
});

Flight::route('/produit/@id:[0-9]+', function (string $id) {
    $produit = fiche_produit((int) $id);
    if (!$produit) {
        Flight::notFound();
        return;
    }
    page('fiche', [
        'titre' => $produit['nom'],
        'produit' => $produit,
        'photos' => photos_produit((int) $id),
    ]);
});

Flight::route('/admin/produits', function () {
    Flight::render('admin/layout', [
        'titre' => 'Produits',
        'contenu' => Flight::view()->fetch('admin/liste', ['produits' => tous_les_produits()]),
    ]);
});

Flight::route('GET /admin/produits/ajout', function () {
    $categories = liste_categories();
    $contenu = Flight::view()->fetch('admin/formulaire', [
        'categories' => $categories,
        'produit' => null,
        'errors' => [],
        'values' => [],
        'action' => '/admin/produits/ajout',
    ]);
    Flight::render('admin/layout', ['titre' => 'Ajouter un produit', 'contenu' => $contenu]);
});

function enregistrer_photos(array $fichiers, int $produitId): array
{
    $stored = [];
    $names = is_array($fichiers['name']) ? $fichiers['name'] : [$fichiers['name']];
    $tmpNames = is_array($fichiers['tmp_name']) ? $fichiers['tmp_name'] : [$fichiers['tmp_name']];
    $errors = is_array($fichiers['error']) ? $fichiers['error'] : [$fichiers['error']];
    foreach ($names as $index => $name) {
        if ($errors[$index] !== UPLOAD_ERR_OK) {
            continue;
        }
        $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        if (!in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            continue;
        }
        $unique = bin2hex(random_bytes(8)) . '.' . $extension;
        if (move_uploaded_file($tmpNames[$index], __DIR__ . '/uploads/' . $unique)) {
            $stmt = Flight::db()->prepare('INSERT INTO photo_produit (produit_id, fichier) VALUES (?, ?)');
            $stmt->execute([$produitId, $unique]);
            $stored[] = $unique;
        }
    }
    return $stored;
}

Flight::route('POST /admin/produits/ajout', function () {
    $data = Flight::request()->data;
    $values = [
        'nom' => trim((string) $data->nom),
        'prix' => trim((string) $data->prix),
        'description' => trim((string) $data->description),
        'note' => (int) $data->note,
        'categorie_id' => (int) $data->categorie_id,
    ];
    $errors = [];
    if ($values['nom'] === '') {
        $errors[] = 'Le nom est obligatoire.';
    }
    if (!is_numeric($values['prix']) || (float) $values['prix'] <= 0) {
        $errors[] = 'Le prix doit etre numerique et superieur a 0.';
    }
    $photoCount = 0;
    if (isset($_FILES['photos']['name'])) {
        $photoNames = is_array($_FILES['photos']['name'])
            ? $_FILES['photos']['name']
            : [$_FILES['photos']['name']];
        $photoCount = count(array_filter($photoNames));
    }
    if ($photoCount < 1) {
        $errors[] = 'Ajoutez au moins une photo.';
    }
    if ($errors) {
        $contenu = Flight::view()->fetch('admin/formulaire', [
            'categories' => liste_categories(),
            'produit' => null,
            'errors' => $errors,
            'values' => $values,
            'action' => '/admin/produits/ajout',
        ]);
        Flight::render('admin/layout', ['titre' => 'Ajouter un produit', 'contenu' => $contenu]);
        return;
    }

    $stmt = Flight::db()->prepare(
        'INSERT INTO produit (nom, prix, description, note, photo, categorie_id) VALUES (?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        $values['nom'], (float) $values['prix'], $values['description'],
        $values['note'], '', $values['categorie_id'],
    ]);
    $produitId = (int) Flight::db()->lastInsertId();
    $stored = enregistrer_photos($_FILES['photos'], $produitId);
    if ($stored) {
        $stmt = Flight::db()->prepare('UPDATE produit SET photo = ? WHERE id = ?');
        $stmt->execute([$stored[0], $produitId]);
    }
    Flight::redirect('/admin/produits');
});

Flight::route('GET /admin/produits/@id:[0-9]+/modifier', function (string $id) {
    $produit = fiche_produit((int) $id);
    if (!$produit) {
        Flight::notFound();
        return;
    }
    $contenu = Flight::view()->fetch('admin/formulaire', [
        'categories' => liste_categories(),
        'produit' => $produit,
        'errors' => [],
        'values' => $produit,
        'action' => '/admin/produits/' . $id . '/modifier',
    ]);
    Flight::render('admin/layout', ['titre' => 'Modifier un produit', 'contenu' => $contenu]);
});

Flight::route('POST /admin/produits/@id:[0-9]+/modifier', function (string $id) {
    $data = Flight::request()->data;
    $values = [
        'nom' => trim((string) $data->nom),
        'prix' => trim((string) $data->prix),
        'description' => trim((string) $data->description),
        'note' => (int) $data->note,
        'categorie_id' => (int) $data->categorie_id,
    ];
    $errors = [];
    if ($values['nom'] === '') {
        $errors[] = 'Le nom est obligatoire.';
    }
    if (!is_numeric($values['prix']) || (float) $values['prix'] <= 0) {
        $errors[] = 'Le prix doit etre numerique et superieur a 0.';
    }
    if ($errors) {
        $produit = array_merge($values, ['id' => (int) $id]);
        $contenu = Flight::view()->fetch('admin/formulaire', [
            'categories' => liste_categories(),
            'produit' => $produit,
            'errors' => $errors,
            'values' => $values,
            'action' => '/admin/produits/' . $id . '/modifier',
        ]);
        Flight::render('admin/layout', ['titre' => 'Modifier un produit', 'contenu' => $contenu]);
        return;
    }
    $stmt = Flight::db()->prepare(
        'UPDATE produit SET nom = ?, prix = ?, description = ?, note = ?, categorie_id = ? WHERE id = ?'
    );
    $stmt->execute([
        $values['nom'], (float) $values['prix'], $values['description'],
        $values['note'], $values['categorie_id'], (int) $id,
    ]);
    if (!empty($_FILES['photos']['name'][0])) {
        enregistrer_photos($_FILES['photos'], (int) $id);
    }
    Flight::redirect('/admin/produits');
});

Flight::route('POST /admin/produits/@id:[0-9]+/supprimer', function (string $id) {
    $photos = photos_produit((int) $id);
    foreach ($photos as $photo) {
        $path = __DIR__ . '/uploads/' . $photo['fichier'];
        if (is_file($path)) {
            unlink($path);
        }
    }
    $stmt = Flight::db()->prepare('DELETE FROM photo_produit WHERE produit_id = ?');
    $stmt->execute([(int) $id]);
    $stmt = Flight::db()->prepare('DELETE FROM produit WHERE id = ?');
    $stmt->execute([(int) $id]);
    Flight::redirect('/admin/produits');
});

Flight::start();
