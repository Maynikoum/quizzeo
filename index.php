
<?php
echo '
<div class="logo">
    <span class="q">Q</span><span class="quiz">UIZZ</span><span class="e">E</span><span class="o">O</span>
</div>

<style>
.logo {
    font-family: Arial;
    font-size: 50px;
    font-weight: bold;
    letter-spacing: 3px;
}

.q { color: #8170ad; }
.quiz { color: #ed6875; }
.e { color: #0085D0 ; }
.o { color: #f5ad35; }
</style>
';
?>


<?php
echo '
<div class="accueil">
    <a href="index.php">Accueil</a>
</div>

<style>
.accueil {
    position: absolute;
    top: 5%;
    left: 65%;
    transform: translate(-50%, -50%);
}

.accueil a {
    text-decoration: none;
    color: #8170ad;
    font-family: Arial;
    font-size: 20px;
    font-weight: bold;
}

.accueil a:hover {
    color: #ed6875;
}
</style>
';
?>


<?php
echo '
<div class="quizz">
    <a href="quizz.php">Quizz</a>
</div>

<style>
.quizz {
    position: absolute;
    top: 5%;
    left: 70%;
    transform: translate(-50%, -50%);
}

.quizz a {
    text-decoration: none;
    color: #ed6875;
    font-family: Arial;
    font-size: 20px;
    font-weight: bold;
}

.quizz a:hover {
    color: #8170ad;
}
</style>
';
?>

<?php
echo '
<div class="connexion">
    <a href="connexion.php">Connexion</a>
</div>

<style>
.connexion {
    position: absolute;
    top: 5%;
    left: 76%;
    transform: translate(-50%, -50%);
}

.connexion a {
    text-decoration: none;
    color: #0085D0;
    font-family: Arial;
    font-size: 20px;
    font-weight: bold;
}

.connexion a:hover {
    color: #8170ad;
}
</style>
';
?>



<?php
echo '
<a href="inscription.php" class="btn-inscription">
    Créer un compte
</a>

<style>
.btn-inscription {
    position: absolute;
    top: 25px;
    left: 1320px;

    padding: 12px 25px;
    background: linear-gradient(90deg, #ed6875, #f3a1a8);
    color: white;
    font-family: Arial;
    font-size: px;
    font-weight: bold;
    text-decoration: none;
    border-radius: 30px;
    transition: 0.3s;
}

.btn-inscription:hover {
    background: #d94d60;
}
</style>
';
?>



<?php
echo '
<div class="bienvenue">
    <h1>Bienvenue sur <span>QUIZZEO !</span></h1>
    <a href="quizz.php">Commencer à jouer !</a>
</div>

<style>
body {
    background-color: #fffafd;
    font-family: Arial, sans-serif;
}

.bienvenue {
    text-align: center;
    margin-top: 90px;
}

h1 {
    font-size: 55px;
    color: #51465d;
}

h1 span {
    color: #ed6875;
}

.bienvenue a {
    display: inline-block;
    margin-top: 25px;
    padding: 17px 38px;
    background: linear-gradient(90deg, #ed6875, #f3a1a8);
    color: white;
    text-decoration: none;
    font-weight: bold;
    border-radius: 35px;
    box-shadow: 0 6px 15px #ed687555;
}

.bienvenue a:hover {
    transform: translateY(-3px);
}
</style>
';
?>









<?php
$user = "";
$emailuser = "";
$passworduser = "";


$client = [$user => "user", $emailuser => "emailuser", $passworduser => "$passworduser"];

echo $user;
echo $emailuser;
echo $passworduser;
?>