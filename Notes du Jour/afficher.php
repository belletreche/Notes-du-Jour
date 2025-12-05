<?php
$file = "presence.txt";

if (!isset($_GET['day'])) {
    die("Aucun jour sélectionné !");
}

$day = $_GET['day'];
$filename = "notes/$day.txt";

if (!file_exists($filename)) {
    die("Aucun journal trouvé pour cette date !");
}

$content = file_get_contents($filename);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Journal du <?= $day ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }
        h2 {
            color: #333;
        }
        p {
            font-size: 16px;
            line-height: 1.5;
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

<h2>Journal du : <?= $day ?></h2>

<p><?= nl2br($content) ?></p>

<br>
<a href="jours.php">Voir tous les jours enregistrés</a>

</body>
</html>
