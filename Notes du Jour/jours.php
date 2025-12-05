<?php
$files = scandir("notes");
$days = [];

foreach ($files as $file) {
    if (pathinfo($file, PATHINFO_EXTENSION) === "txt") {
        $days[] = basename($file, ".txt");
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tous les journaux</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }
        h2 {
            color: #333;
        }
        ul {
            list-style-type: none;
            padding: 0;
        }
        li {
            margin: 10px 0;
        }
        a {
            text-decoration: none;
            color: #0066cc;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<h2>Liste des jours enregistrés</h2>

<ul>
<?php foreach ($days as $day): ?>
    <li>
        <a href="afficher.php?day=<?= $day ?>"><?= $day ?></a>
    </li>
<?php endforeach; ?>
</ul>

<br>
<a href="ajouter.php">Ajouter une nouvelle note</a>

</body>
</html>
