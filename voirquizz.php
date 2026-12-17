<?php

session_start();
require_once __DIR__ . '/Database.php';

$utilisateur = $_SESSION['user'] ?? null;
if (!is_array($utilisateur) || !isset($utilisateur['id_utilisateur'])) {
    header('Location: connexion.php');
    exit();
}

$idQuizRecu = $_GET['id_quiz'] ?? $_POST['id_quiz'] ?? null;
$token = $_GET['token'] ?? '';
$e = static function ($valeur): string {
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
};

if (!is_string($token)) {
    http_response_code(400);
    exit('Token de quiz invalide.');
}
if ($token !== '' && !preg_match('/\A[a-f0-9]{64}\z/i', $token)) {
    http_response_code(400);
    exit('Token de quiz invalide.');
}

$pdo = Database::getPdo();
if ($token === '' && $idQuizRecu === null) {
    $requete = $pdo->prepare(
        'SELECT id_quiz, titre, date_creation
         FROM quiz
         WHERE id_utilisateur = :id_utilisateur
         ORDER BY date_creation DESC'
    );
    $requete->execute(['id_utilisateur' => $utilisateur['id_utilisateur']]);
    $mesQuiz = $requete->fetchAll();
    ?>
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Mes quiz</title>
    </head>
    <body>
        <h1>Mes quiz</h1>
        <?php if ($mesQuiz === []): ?>
            <p>Vous n'avez pas encore créé de quiz.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($mesQuiz as $monQuiz): ?>
                    <li>
                        <a href="voirquizz.php?id_quiz=<?= (int) $monQuiz['id_quiz'] ?>">
                            <?= $e($monQuiz['titre']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <p><a href="creerquizz.php">Créer un quiz</a></p>
    </body>
    </html>
    <?php
    exit();
}

$idQuiz = filter_var($idQuizRecu, FILTER_VALIDATE_INT);
if ($token === '' && ($idQuiz === false || $idQuiz === null || $idQuiz < 1)) {
    http_response_code(400);
    exit('Identifiant de quiz invalide.');
}

if ($token !== '') {
    $requete = $pdo->prepare(
        'SELECT * FROM quiz WHERE token_lien = :token AND id_utilisateur = :id_utilisateur'
    );
    $requete->execute([
        'token' => $token,
        'id_utilisateur' => $utilisateur['id_utilisateur'],
    ]);
} else {
    $requete = $pdo->prepare(
        'SELECT * FROM quiz WHERE id_quiz = :id_quiz AND id_utilisateur = :id_utilisateur'
    );
    $requete->execute([
        'id_quiz' => $idQuiz,
        'id_utilisateur' => $utilisateur['id_utilisateur'],
    ]);
}

$quiz = $requete->fetch();
if (!$quiz) {
    http_response_code(404);
    exit('Quiz introuvable.');
}

$requete = $pdo->prepare(
    'SELECT question.id_question, question.num_question, question.enonce,
            choix.num_choix, choix.libelle, choix.est_correct
     FROM question
     LEFT JOIN choix ON choix.id_question = question.id_question
     WHERE question.id_quiz = :id_quiz
     ORDER BY question.num_question, choix.num_choix'
);
$requete->execute(['id_quiz' => $quiz['id_quiz']]);
$lignes = $requete->fetchAll();

$questions = [];
foreach ($lignes as $ligne) {
    $idQuestion = $ligne['id_question'];
    if (!isset($questions[$idQuestion])) {
        $questions[$idQuestion] = [
            'num_question' => $ligne['num_question'],
            'enonce' => $ligne['enonce'],
            'choix' => [],
        ];
    }

    if ($ligne['libelle'] !== null) {
        $questions[$idQuestion]['choix'][] = [
            'libelle' => $ligne['libelle'],
            'est_correct' => (bool) $ligne['est_correct'],
        ];
    }
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $e($quiz['titre']) ?></title>
    <style>
        body { max-width: 800px; margin: 2rem auto; padding: 0 1rem; font-family: Arial, sans-serif; }
        .question { margin: 1.5rem 0; padding: 1rem; border: 1px solid #ddd; border-radius: 8px; }
        .question h2 { margin-top: 0; font-size: 1.15rem; }
    </style>
</head>
<body>
    <h1><?= $e($quiz['titre']) ?></h1>
    <?php if ($questions === []): ?>
        <p>Ce quiz ne contient pas encore de question.</p>
    <?php else: ?>
        <?php foreach ($questions as $question): ?>
            <section class="question">
                <h2>Question <?= $e($question['num_question']) ?> : <?= $e($question['enonce']) ?></h2>
                <?php if ($question['choix'] === []): ?>
                    <p>Aucun choix n’a été ajouté à cette question.</p>
                <?php else: ?>
                    <ul>
                        <?php foreach ($question['choix'] as $choix): ?>
                            <li>
                                <?= $e($choix['libelle']) ?>
                                <?php if ($choix['est_correct']): ?>
                                    <strong>(bonne réponse)</strong>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </section>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>
