<?php
declare(strict_types=1);
session_start();

$token = $_GET['token'] ?? '';
if ($token !== '' && !preg_match('/\A[a-f0-9]{64}\z/i', $token)) {
    http_response_code(400);
    exit('Token de quizz invalide.');
}
$formId = $token !== '' ? $token : 'quiz1';

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quizzeo</title>
    <link rel="stylesheet" href="style.css">
    <style>
        form {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 40px;
            align-items: center;
            text-align: center;
            justify-content: center;
            margin-left: 15px;
            margin-top: 40px;
        }

        p {
            margin-left: 60%;
        }

        h4 {
            max-width: 260px;
        }

        nav {
            margin-top: 25px;
            margin-left: 25px;
        }
    </style>
</head>

<body>
    <header>
        <div class="logo">
        <span class="q">Q</span><span class="quiz">UIZZ</span><span class="e">E</span><span class="o">O</span>
    </div>

    <!-- MENU -->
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
    </header>
    <form id="<?= htmlspecialchars($formId, ENT_QUOTES, 'UTF-8') ?>" method="post" action="Resultats.php">
        <?php if ($token !== ''): ?>
            <input type="hidden" name="token" value="<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>">
        <?php endif; ?>
        <fieldset>
            <legend>En quelle année débute la seconde Guerre Mondiale?</legend>
            <input type="radio" id="1933" name="question_1" value="1933" class="bouton" required>
            <label for="1933">1933</label>
            <input type="radio" id="1935" name="question_1" value="1935" class="bouton" required>
            <label for="1935">1935</label>
            <input type="radio" id="1939" name="question_1" value="1939" class="bouton" required>
            <label for="1939">1939</label>
            <input type="radio" id="1945" name="question_1" value="1945" class="bouton" required>
            <label for="1945">1945</label>
        </fieldset>
        <fieldset>
            <legend>Quel pays était séparé en deux durant la Guerre froide?</legend>
            <input type="radio" id="Italie" name="question_2" value="Italie" class="bouton" required>
            <label for="Italie">Italie</label>
            <input type="radio" id="Russie" name="question_2" value="Russie" class="bouton" required>
            <label for="Russie">Russie</label>
            <input type="radio" id="France" name="question_2" value="France" class="bouton" required>
            <label for="France">France</label>
            <input type="radio" id="Allemagne" name="question_2" value="Allemagne" class="bouton" required>
            <label for="Allemagne">Allemagne</label>
        </fieldset>
        <fieldset>
            <legend>Quel empereur avait conquis tous la majorité des territoires autour de la Méditerranée?</legend>
            <input type="radio" id="Charlemagne" name="question_3" value="Charlemagne" class="bouton" required>
            <label for="Charlemagne">Charlemagne</label>
            <input type="radio" id="Mussolini" name="question_3" value="Mussolini" class="bouton" required>
            <label for="Mussolini">Mussolini</label>
            <input type="radio" id="César" name="question_3" value="César" class="bouton" required>
            <label for="César">César</label>
            <input type="radio" id="Constantin 1er" name="question_3" value="Constantin-1er" class="bouton" required>
            <label for="Constantin-1er">Constantin 1er</label>
        </fieldset>
        <fieldset>
            <legend>Au Moyen-Âge, les animaux pouvaient être jugés pour des délits.</legend>
            <input type="radio" id="vrai1" name="question_4" value="vrai1" class="bouton" required>
            <label for="vrai1">Vrai</label>
            <input type="radio" id="faux1" name="question_4" value="faux1" class="bouton" required>
            <label for="faux1">Faux</label>
        </fieldset>
        <input type="submit" value="Envoyer">
    </form>
    <button>Gérer le quiz</button>
    <button>Voir vos quiz</button>
</body>
<script>

    // const utilisateurAdmin = true; // à remplacer par isset avec admin quand la page de creation de compte sera finie
    //if (utilisateurAdmin) {
    // const tpl = document.getElementById("gerer-1")
    // document.getElementById("bouton1").appendChild(tpl.content.cloneNode(true));
    // }







    /* const deja_repondu = []

    const reponses = {}

    const tousLesBoutonsFaux = document.querySelectorAll(".faux");
    console.log(tousLesBoutonsFaux);

    tousLesBoutonsFaux.forEach((unBouton) => {
        unBouton.addEventListener("click", function (e) {
            console.log(deja_repondu);

            console.log("faux");
            if (deja_repondu.includes(e.target.name)) {
                console.log("deja repondu")
                return
            } else {
                deja_repondu.push(e.target.name)
                reponses[e.target.name] = e.target.value;

            }

            console.log(reponses);



            console.log(e)
        })
    })

    const tousLesBoutonsVrai = document.querySelectorAll(".vrai");
    console.log(tousLesBoutonsVrai);

    tousLesBoutonsVrai.forEach((unBoutton) => {
        unBoutton.addEventListener("click", function (e) {
            console.log("vrai");

        })
    })

    const radios = document.querySelectorAll('input[name="question_1"]');
    radios.forEach(radio => {
        radio.addEventListener('change', (event) => {
            radios.disabled === true;
            console.log(event)

        });
    });
    */
</script>

</html>