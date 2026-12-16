<?php 
require_once __DIR__ . '/init.php';

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="connexion.php">
    <link rel="stylesheet" href="Accueil.php">
</head>
<body>
    

    <div class="logo">
        <span class="q">Q</span><span class="quiz">UIZZ</span><span class="e">E</span><span class="o">O</span>
    </div>

    <div class="accueil">
        <a href="index.php">Accueil</a>
    </div>

    <div class="quizz">
        <a href="inscription.php">Quizz</a>
    </div>

    <div class="connexion">
        <a href="connexion.php">Connexion</a>
    </div>

    <a href="inscription.php" class="btn-inscription">
        Créer un compte
    </a>

    <div class="bienvenue">
        <h1>Bienvenue sur <span>QUIZZEO !</span></h1>
        <a href="inscription.php">Commencer à jouer !</a>
    </div>

</body>
</html>