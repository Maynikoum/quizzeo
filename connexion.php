<?php
session_start();
require_once __DIR__ . '/init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';}
    

require_once __DIR__ . '/Database.php';
echo "";

if($_SERVER["REQUEST_METHOD"] === "POST") {
    echo "Je suis une requête en POST, c'est ici que je vais gérer la création de mon user";
    
    $new_user = [
        "email"=>$_POST["email"],
        "mot_de_passe"=> $_POST["mot_de_passe"],
    
    ];

    var_dump($new_user);

    if(isset($new_user["email"]) && isset($new_user["motdepasse"])) {
    $pdo = Database::getPdo();

    $requete = $pdo->query("INSERT INTO utilisateur (email, mot_de_passe)
     VALUES (:email, :mot_de_passe)");

    $requete->execute([
        "email" => $new_user["email"],
        "mot_de_passe" => $new_user["mot_de_passe"]
    ]);

    echo $pdo->lastInsertId();


    var_dump($pdo);

    };
    exit();


}
?>
<div class="logo">
        <span class="q">Q</span><span class="quiz">UIZZ</span><span class="e">E</span><span class="o">O</span>
    </div>

    <div class="accueil">
        <a href="index.php">Accueil</a>
    </div>

    <div class="quizz">
        <a href="Accueil.php">Quizz</a>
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
<link rel="stylesheet" href="index.php">
<body>
    <div class="logo">
        <span class="q">Q</span><span class="quiz">UIZZ</span><span class="e">E</span><span class="o">O</span>
    </div>

    <div class="accueil">
        <a href="index.php">Accueil</a>
    </div>

    <div class="quizz">
        <a href="Accueil.php">Quizz</a>
    </div>

    <div class="connexion">
        <a href="connexion.php">Connexion</a>
    </div>

    <a href="inscription.php" class="btn-inscription">
        Créer un compte
    </a>
<form action="" method="post">
    <div>
        <p class="paragraphe1"><strong>CONNEXION AU COMPTE :</strong></p><br><br>
        <label for="email"><strong>Email :</strong></label>
        <input type="text" id="email" name="email" placeholder="julienpoirier7770@gmail.com" required>
    </div> <br>
    <div>
    <label for="mot_de_passe"><strong>Mot de passe :</strong></label>
    <input type="mot_de_passe" id="mot_de_passe" name="mot_de_passe" required>
    </div>

<br><br>
<button type="submit"><strong>Connexion</strong></button><br>
<p>Vous n'avez pas de compte ? <br><br>Créer un compte ici : <a href="inscription.php">Créer un compte</a></p>
</form>    

</body>
</html>
<footer></footer>
