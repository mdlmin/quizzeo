<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$id = $_GET['id'] ?? '';
$quiz = findQuiz($id);
$errors = [];
$result = null;
$answers = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['quiz_id'] ?? '';
    $quiz = findQuiz($id);
    if (!$quiz) {
        $errors[] = 'Ce quiz est introuvable.';
    } else {
        foreach ($quiz['questions'] as $index => $question) {
            $key = 'q' . $index;
            $chosen = $_POST[$key] ?? null;
            if ($chosen !== null && !is_string($chosen)) {
                $chosen = null;
            }
            if ($chosen !== null && !in_array($chosen, $question['choices'], true)) {
                $errors[] = 'La réponse à la question ' . ($index + 1) . ' est invalide.';
                $chosen = null;
            }
            $answers[$index] = $chosen;
        }
        if (!$errors) {
            $result = calculateScore($quiz, $answers);
        }
    }
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $quiz ? e($quiz['title']) . ' - ' : '' ?>Quizzeo</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<?php require __DIR__ . '/../includes/header.php'; ?>

<main class="shell">
<?php if (!$quiz): ?>
    <section class="message-card">
        <div class="message-icon" aria-hidden="true">?</div>
        <h1>Quiz introuvable</h1>
        <p>L’identifiant est absent ou ne correspond à aucun quiz.</p>
        <a class="button button-primary" href="index.php">Retour au catalogue</a>
    </section>
<?php elseif ($result): ?>
    <section class="result-layout">
        <div class="result-summary">
            <span class="eyebrow">Résultat</span>
            <h1><?= e($quiz['title']) ?></h1>
            <div class="score-ring" style="--score: <?= round(($result['score'] / $result['total']) * 360) ?>deg">
                <div><strong><?= $result['score'] ?> / <?= $result['total'] ?></strong><span>points</span></div>
            </div>
            <p class="score-message"><?= $result['score'] === $result['total'] ? 'Excellent, tout est juste !' : 'Bravo pour cette participation.' ?></p>
            <div class="result-actions">
                <a class="button button-primary" href="index.php">Retour au catalogue</a>
                <a class="button button-secondary" href="quiz.php?id=<?= e($quiz['id']) ?>">Recommencer</a>
            </div>
        </div>

        <div class="correction-list">
            <h2>Correction détaillée</h2>
            <?php foreach ($quiz['questions'] as $index => $question): ?>
                <?php
                $given = $answers[$index];
                $correct = $question['answer'];
                $isCorrect = $given === $correct;
                ?>
                <article class="correction-item <?= $isCorrect ? 'is-correct' : 'is-wrong' ?>">
                    <div class="correction-status" aria-hidden="true"><?= $isCorrect ? '✓' : '×' ?></div>
                    <div>
                        <h3><?= ($index + 1) ?>. <?= e($question['text']) ?></h3>
                        <p><span>Ta réponse :</span> <?= $given === null ? '<strong>Sans réponse</strong>' : e($given) ?></p>
                        <p><span>Bonne réponse :</span> <strong><?= e($correct) ?></strong></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
<?php else: ?>
    <?php if ($errors): ?>
        <div class="alert"><?= implode('<br>', array_map('e', $errors)) ?></div>
    <?php endif; ?>
    <section class="quiz-page">
        <a class="back-link" href="index.php">← Retour au catalogue</a>
        <header class="quiz-header">
            <span class="eyebrow">Quiz</span>
            <h1><?= e($quiz['title']) ?></h1>
            <p><?= e($quiz['description']) ?></p>
        </header>

        <form method="post" class="question-form">
            <input type="hidden" name="quiz_id" value="<?= e($quiz['id']) ?>">
            <?php foreach ($quiz['questions'] as $index => $question): ?>
                <fieldset class="question-block">
                    <legend>
                        <span class="question-number"><?= $index + 1 ?></span>
                        <span><?= e($question['text']) ?></span>
                    </legend>
                    <div class="answer-grid">
                        <?php foreach ($question['choices'] as $choiceIndex => $choice): ?>
                            <?php $choiceId = 'q' . $index . '-' . $choiceIndex; ?>
                            <label class="answer-option" for="<?= $choiceId ?>">
                                <input type="radio" id="<?= $choiceId ?>" name="q<?= $index ?>" value="<?= e($choice) ?>">
                                <span class="radio-mark"></span>
                                <span><?= e($choice) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </fieldset>
            <?php endforeach; ?>
            <button class="button button-primary submit-button" type="submit">Valider mes réponses <span aria-hidden="true">→</span></button>
        </form>
    </section>
<?php endif; ?>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
