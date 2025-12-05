<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Journal Personnel</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }
        h1 {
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

<h1>Bienvenue dans votre Journal Personnel</h1>

<ul>
    <li><a href="ajouter.php">➕ Ajouter une note</a></li>
    <li><a href="jours.php">📅 Voir tous les jours enregistrés</a></li>
    
    <?php
        // Afficher la note du jour s'il existe
        $today = date("Y-m-d");
        if (file_exists("notes/$today.txt")) {
            echo "<li><a href='afficher.php?day=$today'>📖 Voir la note d'aujourd'hui ($today)</a></li>";
        }
    ?>
</ul>

</body>
</html>
