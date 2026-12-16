<?php

// Page qui s'occupe des résultats (calcul du total des points, afficher la bonne réponse et dire si bonne reponse ou mauvaise) V
// Envoyer les données dans une autre page qui s'occupe des resultats V
// Ne pas pouvoir choisir une autre réponse apres avoir choisi une premiere fois X
// Envoyer les données quand on appuyes sur le bouton envoyer V
// Différencier les utilisateurs pour limiter certains accès à des services X

$reponses = [
    ['name' => 'question_1'],
    ['name' => 'question_2'],
    ['name' => 'question_3'],
    ['name' => 'question_4'],
];

function e(string $reponses): string
{
    return htmlspecialchars($reponses, ENT_QUOTES, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reponseQuestion1 = $_POST[$reponses[0]['name']];
    $choixQuestion1 = ['1933', '1935', '1939', '1945'];
    $reponseQuestion2 = $_POST[$reponses[1]['name']];
    $choixQuestion2 = ['Italie', 'Russie', 'France', 'Allemagne'];
    $reponseQuestion3 = $_POST[$reponses[2]['name']];
    $choixQuestion3 = ['Charlemagne', 'Mussolini', 'César', 'Constantin 1er'];
    $reponseQuestion4 = $_POST[$reponses[3]['name']];
    $choixQuestion4 = ['vrai1', 'faux1'];

    $count =0;

    if (in_array($reponseQuestion1, $choixQuestion1, true)) {
        $reponses[0]['resultat'] = $reponseQuestion1 === '1939' ? 'vrai' : 'faux';
        if ($reponseQuestion1 === '1939') {
            echo 'Bonne réponse !<br>';
            $count ++;
        } else if ($reponseQuestion1 !== '1939') {
            echo 'Mauvaise réponse. La bonne réponse est 1939<br>';
        }
    }
    if (in_array($reponseQuestion2, $choixQuestion2, true)) {
        $reponses[1]['resultat'] = $reponseQuestion2 === 'Allemagne' ? 'vrai' : 'faux';
        if ($reponseQuestion2 === 'Allemagne') {
            echo 'Bonne réponse !<br>';
            $count ++;
        } else if ($reponseQuestion2 !== 'Allemagne') {
            echo 'Mauvaise réponse. La bonne réponse est Allemagne<br>';
        }
    }
    if (in_array($reponseQuestion3, $choixQuestion3, true)) {
        $reponses[2]['resultat'] = $reponseQuestion3 === 'César' ? 'vrai' : 'faux';
        if ($reponseQuestion3 === 'César') {
            echo 'Bonne réponse !<br>';
            $count ++;
        } else if ($reponseQuestion3 !== 'César') {
            echo 'Mauvaise réponse. La bonne réponse est César<br>';
        }
    }
    if (in_array($reponseQuestion4, $choixQuestion4, true)) {
        $reponses[3]['resultat'] = $reponseQuestion4 === 'vrai1' ? 'vrai' : 'faux';
        if ($reponseQuestion4 === 'vrai1') {
            echo 'Bonne réponse !<br>';
            $count ++;
        } else if ($reponseQuestion4 !== 'vrai1') {
            echo 'Mauvaise réponse. La bonne réponse est Vrai<br>';
        } 
    }
    
}
echo "Vous avez obtenu un total de $count points !";
