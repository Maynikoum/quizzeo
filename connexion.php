<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
}?>
<div class="logo">
        <span class="q">Q</span><span class="quiz">UIZZ</span><span class="e">E</span><span class="o">O</span>
    </div>

    <!-- MENU -->
    <div class="accueil">
        <a href="index.php">Accueil</a>
    </div>

    <div class="quizz">
        <a href="quizz.php">Quizz</a>
    </div>

    <div class="connexion">
        <a href="connexion.php">Connexion</a>
    </div>

    <a href="inscription.php" class="btn-inscription">
        Créer un compte
    </a>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page de connexion</title>
</head>
<link rel="stylesheet" href="style.css">
<body>
<form action="" method="post">
    <div>
        <p class="paragraphe1"><strong>Connexion au compte :</strong></p>
        <label for="email">Email :</label>
        <input type="text" id="email" name="email" placeholder="julienpoirier7770@gmail.com" required>
    </div> <br>
    <div>
    <label for="password">Mot de passe :</label>
    <input type="password" id="password" name="password" required>
    </div>

<br>
<button type="submit">Connexion</button>
</form>    

</body>
</html>

