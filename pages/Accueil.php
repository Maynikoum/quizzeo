<?php
session_start();


?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quizzeo</title>
    <style>
        body {
            background-color: #EDC7B7;
            margin: 0;
        }
        header {
            background-color: #db9a6f;
            display: flex;
            justify-content: space-around;
            width: 100%;
        }
        main {
            display: grid;
            margin: auto;
        }
        p {
            margin-left: 60%;
        }
    </style>
</head>
<body>
    <header>
        <h2>Page d'Accueil</h2>
        <p>Accéder aux quiz</p>
    </header>
    <main>
        <form method="post" action="Accueil.php">
            <select id="q1" name="q1">
                <label for="q1">Test1</label>
                <option value="oui1">Oui</option>
                <option value="non1">Non</option>
            </select>
        </form>
        <form method="post" action="Accueil.php">
            <select id="q2" name="q2">
                <label for="q2">Test1</label>
                <option value="oui2">Oui</option>
                <option value="non2">Non</option>
            </select>
        </form>
        <form method="post" action="Accueil.php">
            <select id="q3" name="q3">
                <label for="q3">Test1</label>
                <option value="oui3">Oui</option>
                <option value="non3">Non</option>
            </select>
        </form>
    </main>
</body>
</html>