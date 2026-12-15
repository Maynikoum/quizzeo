
<?php
echo '
<style>
body {
    background-color: #fffafd;
    font-family: Arial, sans-serif;
    margin: 0;
}

/* LOGO */
.logo {
    position: absolute;
    top: 10px;
    left: 10px;
    font-size: 35px;
    font-weight: bold;
    letter-spacing: 1px;
}

.q { color: #8170ad; }
.quiz { color: #ed6875; }
.e { color: #0085D0; }
.o { color: #f5ad35; }

/* MENU */
.accueil, .quizz, .connexion {
    position: absolute;
    top: 35px;
    transform: translate(-50%, -50%);
}

.accueil { left: 64%; }
.quizz { left: 70%; }
.connexion { left: 77%; }

.accueil a, .quizz a, .connexion a {
    text-decoration: none;
    font-size: 16px;
    font-weight: bold;
}

.accueil a { color: #8170ad; }
.quizz a { color: #ed6875; }
.connexion a { color: #0085D0; }

/* BOUTON INSCRIPTION */
.btn-inscription {
    position: absolute;
    top: 20px;
    right: 50px;
    padding: 10px 22px;
    background: linear-gradient(90deg, #ed6875, #f3a1a8);
    color: white;
    font-size: 15px;
    font-weight: bold;
    text-decoration: none;
    border-radius: 30px;
}

/* ACCUEIL */
.bienvenue {
    text-align: center;
    margin-top: 145px;
}

h1 {
    font-size: 38px;
    color: #51465d;
}

h1 span {
    color: #ed6875;
}

.bienvenue a {
    display: inline-block;
    margin-top: 20px;
    padding: 13px 30px;
    background: linear-gradient(90deg, #ed6875, #f3a1a8);
    color: white;
    font-size: 14px;
    font-weight: bold;
    text-decoration: none;
    border-radius: 35px;
    box-shadow: 0 6px 15px #ed687555;
}
</style>

<div class="logo">
    <span class="q">Q</span><span class="quiz">UIZZ</span><span class="e">E</span><span class="o">O</span>
</div>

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

<div class="bienvenue">
    <h1>Bienvenue sur <span>QUIZZEO !</span></h1>
    <a href="quizz.php">Commencer à jouer !</a>
</div>
';
?>
