<?php

session_start();
require_once __DIR__ . '/Database.php';

$utilisateur = $_SESSION['user'] ?? null;
if (!is_array($utilisateur) || !isset($utilisateur['id_utilisateur'])) {
    header('Location: connexion.php');
    exit();
}

$pdo = Database::getPdo();
if (isset($_POST['id_quiz'])) {
    // Vérifie si l'id_quiz est bien un entier et si l'id_quiz est existant
    $idQuiz = filter_var($_POST['id_quiz'], FILTER_VALIDATE_INT);
    if ($idQuiz === false || $idQuiz === null || $idQuiz < 1) {
        http_response_code(400);
        exit('Identifiant de quiz invalide.');
    }

    $requete = $pdo->prepare(
        'SELECT * FROM quiz WHERE id_quiz = :id_quiz AND id_utilisateur = :id_utilisateur'
    );
    $requete->execute([
        'id_quiz' => $idQuiz,
        'id_utilisateur' => $utilisateur['id_utilisateur'],
    ]);
    $quiz = $requete->fetch();
    if (!$quiz) {
        http_response_code(404);
        exit('Quiz introuvable.');
    }
    $requete = $pdo->prepare(
        'SELECT * FROM question WHERE id_quiz = :id_quiz ORDER BY num_question'
    );
    $requete->execute([
        'id_quiz' => $idQuiz,
    ]);
    $question = $requete->fetchAll();
    if (!$question) {
        http_response_code(404);
        exit('Questions introuvables');
    }
    var_dump($question);
    $requete = $pdo->prepare(
        'SELECT choix.*
         FROM choix
         INNER JOIN question ON question.id_question = choix.id_question
         WHERE question.id_quiz = :id_quiz
         ORDER BY question.num_question, choix.num_choix'
    );
    $requete->execute([
        'id_quiz' => $idQuiz,
    ]);
    $choix = $requete->fetchAll();
    if (!$choix) {
        http_response_code(404);
        exit('Choix introuvables');
    }
}


