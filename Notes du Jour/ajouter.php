<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une note</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }
        h2 {
            color: #333;
        }
        textarea {
            width: 100%;
            font-size: 16px;
            padding: 10px;
            box-sizing: border-box;
        }
        button {
            padding: 10px 20px;
            font-size: 16px;
            background-color: #0066cc;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #004999;

        }
        </style>
</head>
<body>

<h2>Journal personnel – Ajouter une note</h2>

<form action="enregistrer.php" method="POST">
    <textarea name="note" rows="10" cols="50" placeholder="Écris ta note ici..." required></textarea>
    <br><br>
    <button type="submit">Enregistrer</button>
</form>

</body>
</html>
