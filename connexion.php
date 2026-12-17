<?php
session_start();
require_once __DIR__ . '/init.php';
require_once __DIR__ . '/Database.php';

$erreur = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST["email"] ?? '';
    $mot_de_passe = $_POST["mot_de_passe"] ?? '';

    if (!empty($email) && !empty($mot_de_passe)) {
        $pdo = Database::getPdo();

        $requete = $pdo->prepare("SELECT * FROM utilisateur WHERE email = :email");
        $requete->execute(["email" => $email]);
        $user = $requete->fetch(PDO::FETCH_ASSOC);

        // Vérification de l'utilisateur et du mot de passe haché
        if ($user && password_verify($mot_de_passe, $user['mot_de_passe'])) {
            // On ne stocke jamais le mot de passe en session
            unset($user['mot_de_passe']);
            $_SESSION['user'] = $user;

            // Redirection vers l'accueil après connexion
            header('Location: index.php');
            exit();
        } else {
            $erreur = "Email ou mot de passe incorrect.";
        }
    } else {
        $erreur = "Veuillez remplir tous les champs.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page de connexion</title>
    <link rel="stylesheet" href="style.css">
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

    <?php if ($erreur): ?>
        <p style="color: red;"><strong><?= htmlspecialchars($erreur) ?></strong></p>
    <?php endif; ?>

    <form action="" method="post">
        <div>
            <p class="paragraphe1"><strong>CONNEXION AU COMPTE :</strong></p><br><br>
            <label for="email"><strong>Email :</strong></label>
            <input type="email" id="email" name="email" placeholder="julienpoirier7770@gmail.com" required>
        </div> <br>
        <div>
            <label for="mot_de_passe"><strong>Mot de passe :</strong></label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" required>
        </div>

        <br><br>
        <button type="submit"><strong>Connexion</strong></button><br>
        <p>Vous n'avez pas de compte ? <br><br>Créer un compte ici : <a href="inscription.php">Créer un compte</a></p>
    </form>    

    <footer></footer>
</body>
</html>
