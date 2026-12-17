<?php
require_once __DIR__ . '/init.php';
session_start();

echo password_hash("AZERTY", PASSWORD_DEFAULT);
$token = $_GET['token'] ?? null;

if (isset($_SESSION["user"])) {
    echo "<h1 class='message'>Je suis connecté</h1>";

    if ($_SESSION["user"]["role"] == "admin") {
        echo "<h2 class='badge'>Je suis admin</h2>";
    }
} else {
    echo "<h1 class='message erreur'>Je ne suis pas connecté</h1>";
}
?>

<?php
    if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
    <a href="gestion_quizz.php" class="btn-admin">Gérer les quizz</a>
<?php
 endif; 
 ?>



<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="connexion.php">
    <link rel="stylesheet" href="index.php">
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
        <?php
        if(isset($_SESSION["user"])) { ?>
            <a href="Accueil.php">Commencer à jouer !</a>
        <?php } elseif (!isset($_SESSION["user"])) { ?>
            <a href="inscription.php">Commencer à jouer !</a>
        <?php } ?>
    </div>

</body>
</html>