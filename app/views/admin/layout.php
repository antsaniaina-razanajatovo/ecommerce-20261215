<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre ?? 'Backoffice') ?> - Hexashop</title>
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="/admin/produits">Hexashop - Administration</a>
            <a class="btn btn-outline-light btn-sm" href="/">Voir la boutique</a>
        </div>
    </nav>
    <main class="container">
        <?= $contenu ?>
    </main>
</body>
</html>
