<?php
session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Creer un quizz</title>
</head>
<body>
    <form action="ajouterquestion.php" method="post">
        <label for="nomquizz">Nom du Quizz</label>
        <input type="text" name="nomquizz" id="nomquizz" required>
        <button type="submit">Créer le quizz</button>
    </form>
</body>
</html>