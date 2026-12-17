
<?php

require_once __DIR__ . '/Database.php';
echo "";

if($_SERVER["REQUEST_METHOD"] === "POST") {
    echo "Je suis une requête en POST, c'est ici que je vais gérer la création de mon user";
    
    $new_user = [
        "email"=>$_POST["email"],
        "mot_de_passe"=> $_POST["mot_de_passe"],
        "nom"=> $_POST["nom"],
        "prenom"=> $_POST["prenom"],
    
    ];

    var_dump($new_user);

    if(isset($new_user["email"]) && isset($new_user["motdepasse"])) {
    $pdo = Database::getPdo();

    $requete = $pdo->query("INSERT INTO utilisateur (nom, prenom, email, mot_de_passe)
     VALUES (:nom, :prenom, :email, :mot_de_passe)");

    $requete->execute([
        "nom" => $new_user["nom"],
        "prenom" => $new_user["prenom"],
        "email" => $new_user["email"],
        "mot_de_passe" => $new_user["mot_de_passe"]
    ]);

    echo $pdo->lastInsertId();


    var_dump($pdo);

    };
    exit();


}
?>

<html>
<head>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Inscription QUIZZEO</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="connexion.php">
</head>

<body>

    <!-- LOGO -->
    <div class="logo">
        <span class="q">Q</span><span class="quiz">UIZZ</span><span class="e">E</span><span class="o">O</span>
    </div>

    <!-- MENU -->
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


    <div class="inscription">

        <h1>Créer un compte</h1>

        <form method="POST" action="inscription.php">
<br>
            <input type="text" name="nom" placeholder="Votre nom" required><br>
<br>
            <input type="text" name="prenom" placeholder="Votre prenom" required><br>
<br>
            <input type="email" name="email" placeholder="Votre adresse mail" required><br>
<br>
            <input type="mot_de_passe" name="mot_de_passe" placeholder="Votre mot de passe" required><br>
<br>
            <button type="submit"><strong>Créer mon compte</strong></button>

        </form>

        <p>Déjà inscrit ?
            <a href="connexion.php">Se connecter</a>
        </p>

    </div>

</body>
</html>

