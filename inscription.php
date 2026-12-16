
<?php
echo "salut";

?>

<html>
<head>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Inscription QUIZZEO</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- LOGO -->
    <div class="logo">
        <span class="q">Q</span><span class="quiz">UIZZ</span><span class="e">E</span><span class="o">O</span>
    </div>

    <!-- MENU -->
    <div class="accueil">
        <a href="index-test.php">Accueil</a>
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

    <!-- FORMULAIRE -->
    <div class="inscription">

        <h1>Créer un compte</h1>

        <form method="POST" action="inscription.php">

            <input type="text" name="nom" placeholder="Votre nom" required>

            <input type="email" name="email" placeholder="Votre adresse mail" required>

            <input type="password" name="motdepasse" placeholder="Votre mot de passe" required>

            <button type="submit">Créer mon compte</button>

        </form>

        <p>Déjà inscrit ?
            <a href="connexion.php">Se connecter</a>
        </p>

    </div>

</body>
</html>
';

?>
