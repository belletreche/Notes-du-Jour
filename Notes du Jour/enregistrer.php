<?php

if (!isset($_POST['note']) || empty(trim($_POST['note']))) {
    die("Impossible d’enregistrer une note vide !");
}

$note = $_POST['note'];
$date = date("Y-m-d");
$filename = "notes/$date.txt";

file_put_contents($filename, $note);

echo "La note du jour ($date) a été enregistrée avec succès !<br>";
echo "<a href='ajouter.php'>Retour</a>";
echo " | ";
echo "<a href='afficher.php?day=$date'>Afficher le journal d’aujourd’hui</a>";

?>
