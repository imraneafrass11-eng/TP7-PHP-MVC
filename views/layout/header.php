
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>BiblioMVC – <?= htmlspecialchars($titrePage) ?></title>

    <style>
        body {
            font-family: system-ui, sans-serif;
            max-width: 800px;
            margin: 2rem auto;
        }

        nav a {
            margin-right: 1rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border-bottom: 1px solid #ddd;
            padding: .5rem;
            text-align: left;
        }

        .erreur {
            color: #b00020;
        }
    </style>
</head>

<body>

<nav>
    <a href="index.php?action=liste">Catalogue</a>
    <a href="index.php?action=formulaire">+ Ajouter un livre</a>
</nav>

<h1><?= htmlspecialchars($titrePage) ?></h1>
