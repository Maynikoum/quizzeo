<?php

session_start();
require_once __DIR__ . '/Database.php';

$utilisateur = $_SESSION['user'] ?? null;
if (!is_array($utilisateur) || !isset($utilisateur['id_utilisateur'])) {
    header('Location: connexion.php');
    exit();
}

$role = $utilisateur['role'] ?? null;
$pdo = Database::getPdo();
if ($role === null) {
    $requete = $pdo->prepare('SELECT role FROM utilisateur WHERE id_utilisateur = :id');
    $requete->execute(['id' => $utilisateur['id_utilisateur']]);
    $role = $requete->fetchColumn() ?: 'utilisateur';
    $_SESSION['user']['role'] = $role; // mise en cache pour les prochaines pages
}

$estAdmin = ($role === 'admin');
$idConnecte = (int) $utilisateur['id_utilisateur'];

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


if ($token === '' && $idQuizRecu === null) {
    if ($estAdmin) {
        $requete = $pdo->prepare(
            'SELECT q.id_quiz, q.titre, q.date_creation, u.nom AS nom_createur
             FROM quiz q
             JOIN utilisateur u ON u.id_utilisateur = q.id_utilisateur
             ORDER BY q.date_creation DESC'
        );
        $requete->execute();
    } else {
        $requete = $pdo->prepare(
            'SELECT id_quiz, titre, date_creation
             FROM quiz
             WHERE id_utilisateur = :id_utilisateur
             ORDER BY date_creation DESC'
        );
        $requete->execute(['id_utilisateur' => $idConnecte]);
    }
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
        <h1><?= $estAdmin ? 'Tous les quiz' : 'Mes quiz' ?></h1>
        <?php if ($mesQuiz === []): ?>
            <p>Vous n'avez pas encore créé de quiz.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($mesQuiz as $monQuiz): ?>
                    <li>
                        <a href="voirquizz.php?id_quiz=<?= (int) $monQuiz['id_quiz'] ?>">
                            <?= $e($monQuiz['titre']) ?>
                            <?php if ($estAdmin && isset($monQuiz['nom_createur'])): ?>
                                — créé par <?= $e($monQuiz['nom_createur']) ?>
                            <?php endif; ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <?php if ($role !== 'utilisateur'): ?>
            <p><a href="creerquizz.php">Créer un quiz</a></p>
        <?php endif; ?>
        <button type="button" onclick="window.location.href='Accueil.php'">Retourner aux quiz</button>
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
    // Accès par lien partagé : n'importe quel utilisateur connecté peut participer.
    $requete = $pdo->prepare('SELECT * FROM quiz WHERE token_lien = :token');
    $requete->execute(['token' => $token]);
} elseif ($estAdmin) {
    // L'admin accède à n'importe quel quiz.
    $requete = $pdo->prepare('SELECT * FROM quiz WHERE id_quiz = :id_quiz');
    $requete->execute(['id_quiz' => $idQuiz]);
} else {
    // Les autres rôles : uniquement leurs propres quiz (accès direct par id).
    $requete = $pdo->prepare(
        'SELECT * FROM quiz WHERE id_quiz = :id_quiz AND id_utilisateur = :id_utilisateur'
    );
    $requete->execute(['id_quiz' => $idQuiz, 'id_utilisateur' => $idConnecte]);
}

$quiz = $requete->fetch();
if (!$quiz) {
    http_response_code(404);
    exit('Quiz introuvable.');
}

$estCreateur = ((int) $quiz['id_utilisateur'] === $idConnecte);
// Seuls l'admin et le créateur voient les bonnes réponses.
$peutVoirReponses = ($estAdmin || $estCreateur);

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
        .actions { margin: 1.5rem 0; display: flex; gap: 0.75rem; flex-wrap: wrap; }
        .btn { display: inline-block; padding: 0.6rem 1.2rem; border-radius: 6px;
               text-decoration: none; color: #fff; background: #2c6e49; border: none; cursor: pointer; }
        .btn-supprimer { background: #b23a48; }
        .btn-participer { background: #1d6fb8; font-size: 1.1rem; }
        .btn-neutre { background: #666; }
    </style>
</head>
<body>
    <h1><?= $e($quiz['titre']) ?></h1>

    <?php if ($estCreateur || $estAdmin): ?>
        <div class="actions">
            <a class="btn" href="modifierquizz.php?id_quiz=<?= (int) $quiz['id_quiz'] ?>">Modifier</a>
            <a class="btn btn-supprimer"
               href="supprimerquizz.php?id_quiz=<?= (int) $quiz['id_quiz'] ?>"
               onclick="return confirm('Supprimer ce quiz ?')">Supprimer</a>
            <?php if (!empty($quiz['token_lien'])): ?>
                <button class="btn btn-neutre" type="button"
                        onclick="navigator.clipboard.writeText('<?= $e($quiz['token_lien']) ?>'); alert('Lien copié !')">
                    Copier le lien de partage
                </button>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="actions">
            <a class="btn btn-participer" href="repondrequizz.php?id_quiz=<?= (int) $quiz['id_quiz'] ?>">
                Répondre au quiz
            </a>
        </div>
    <?php endif; ?>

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
                                <?php if ($peutVoirReponses && $choix['est_correct']): ?>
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