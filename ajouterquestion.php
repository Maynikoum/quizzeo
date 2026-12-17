<?php

session_start();
require_once __DIR__ . '/Database.php';
// Si il n'y a pas eu de quizz créé précédemment, renvoie vers la page de création de quizz
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: creerquizz.php');
    exit();
}
// Si l'utilisateur n'est pas connecté, renvoie vers la page de connexion
$utilisateur = $_SESSION['user'] ?? null;
if (!is_array($utilisateur) || !isset($utilisateur['id_utilisateur'])) {
    header('Location: connexion.php');
    exit();
}

$pdo = Database::getPdo();
$message = '';

if (isset($_POST['id_quiz'])) {
    // Vérifie si l'id_quiz est bien un entier et si l'id_quiz est existant
    $idQuiz = filter_var($_POST['id_quiz'], FILTER_VALIDATE_INT);
    if ($idQuiz === false || $idQuiz === null || $idQuiz < 1) {
        http_response_code(400);
        exit('Identifiant de quiz invalide.');
    }

    $requete = $pdo->prepare(
        'SELECT titre FROM quiz WHERE id_quiz = :id_quiz AND id_utilisateur = :id_utilisateur'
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
    $titre = $quiz['titre'];

    $question = $_POST['question'] ?? '';
    $reponses = $_POST['reponses'] ?? [];
    $bonneReponse = filter_var($_POST['bonne_reponse'] ?? null, FILTER_VALIDATE_INT);
    // Conditions si il y a un manque d'élements
    if (
        !is_string($question)
        || trim($question) === ''
        || !is_array($reponses)
        || count($reponses) !== 4
        || count(array_filter($reponses, 'is_string')) !== 4
        || $bonneReponse === false
        || $bonneReponse === null
        || $bonneReponse < 0
        || $bonneReponse > 3
    ) {
        http_response_code(400);
        exit('Veuillez saisir la question, ses quatre réponses et choisir la bonne réponse.');
    }

    $question = trim($question);
    $reponses = array_map('trim', $reponses);
    if (in_array('', $reponses, true)) {
        http_response_code(400);
        exit('Les quatre réponses sont obligatoires.');
    }

    $pdo->beginTransaction();
    // Attribue un id aux questions
    $idQuestion = (int) $pdo->query('SELECT COALESCE(MAX(id_question), 0) + 1 FROM question')->fetchColumn();
    $requete = $pdo->prepare('SELECT COUNT(*) + 1 FROM question WHERE id_quiz = :id_quiz');
    $requete->execute(['id_quiz' => $idQuiz]);
    $numeroQuestion = $requete->fetchColumn();
    // Envoi des données
    $requete = $pdo->prepare(
        'INSERT INTO question (id_question, num_question, enonce, type, points, id_quiz)
         VALUES (:id_question, :num_question, :enonce, :type, :points, :id_quiz)'
    );
    $requete->execute([
        'id_question' => $idQuestion,
        'num_question' => $numeroQuestion,
        'enonce' => $question,
        'type' => 'choix_multiple',
        'points' => 1,
        'id_quiz' => $idQuiz,
    ]);
    // Attribut un id aux choix
    $idChoix = (int) $pdo->query('SELECT COALESCE(MAX(id_choix), 0) + 1 FROM choix')->fetchColumn();
    $requete = $pdo->prepare(
        'INSERT INTO choix (id_choix, num_choix, libelle, est_correct, id_question)
         VALUES (:id_choix, :num_choix, :libelle, :est_correct, :id_question)'
    );
    foreach ($reponses as $index => $reponse) {
        $requete->execute([
            'id_choix' => $idChoix + $index,
            'num_choix' => $index + 1,
            'libelle' => $reponse,
            'est_correct' => $index === $bonneReponse ? 1 : 0,
            'id_question' => $idQuestion,
        ]);
    }

    $pdo->commit();
    $message = 'Question ajoutée au quiz.';
} else {
    $titre = trim($_POST['nomquizz'] ?? '');
    if ($titre === '') {
        http_response_code(400);
        exit('Le nom du quizz est obligatoire.');
    }
    // Génère un token random
    $token = bin2hex(random_bytes(32));
    $idQuiz = (int) $pdo->query('SELECT COALESCE(MAX(id_quiz), 0) + 1 FROM quiz')->fetchColumn();
    $requete = $pdo->prepare(
        'INSERT INTO quiz (id_quiz, titre, type, statut, actif, token_lien, date_creation, id_utilisateur)
         VALUES (:id_quiz, :titre, :type, :statut, :actif, :token_lien, NOW(), :id_utilisateur)'
    );
    $requete->execute([
        'id_quiz' => $idQuiz,
        'titre' => $titre,
        'type' => 'quiz',
        'statut' => 'brouillon',
        'actif' => 1,
        'token_lien' => $token,
        'id_utilisateur' => $utilisateur['id_utilisateur'],
    ]);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajout des questions</title>
</head>
<body>
    <h1>Ajouter une question au quiz : <?= htmlspecialchars($titre, ENT_QUOTES, 'UTF-8') ?></h1>
    <?php if ($message !== ''): ?>
        <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <form action="ajouterquestion.php" method="post">
        <input type="hidden" name="id_quiz" value="<?= (int) $idQuiz ?>">
        <label for="question">Question :</label><br>
        <input type="text" name="question" id="question"><br>
        <fieldset>
            <legend>Réponses proposées (choisissez la bonne réponse) :</legend>
            <?php for ($index = 0; $index < 4; $index++): ?>
                <input
                    type="radio"
                    name="bonne_reponse"
                    value="<?= $index ?>"
                    id="bonne_reponse_<?= $index ?>"
                    required
                >
                <label for="reponse_<?= $index ?>">Réponse <?= $index + 1 ?> :</label>
                <input
                    type="text"
                    name="reponses[]"
                    id="reponse_<?= $index ?>"
                    required
                ><br>
            <?php endfor; ?>
        </fieldset>
        <button type="submit">Ajouter la question</button>
        <button type="button" onclick="window.location.href='Accueil.php'">Retourner vers les quizz</button>
        <button type="button" onclick="window.location.href='voirquizz.php'">Voir ses quizz</button>
    </form>
</body>
</html>