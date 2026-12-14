<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$errors = [];
$createdLink = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($title === '') $errors['title'] = 'Indiquez un titre.';
    if ($description === '') $errors['description'] = 'Indiquez une courte description.';

    $questions = [];
    for ($i = 0; $i < 5; $i++) {
        $text = trim($_POST["q{$i}_text"] ?? '');
        $choices = [
            trim($_POST["q{$i}_choice1"] ?? ''),
            trim($_POST["q{$i}_choice2"] ?? ''),
            trim($_POST["q{$i}_choice3"] ?? ''),
        ];
        $answerPosition = trim($_POST["q{$i}_answer"] ?? '');
        $answer = $answerPosition !== '' && preg_match('/^choice([1-3])$/', $answerPosition, $match)
            ? $choices[(int) $match[1] - 1]
            : '';

        if ($text === '') $errors["q{$i}_text"] = 'Énoncé manquant pour la question ' . ($i + 1) . '.';
        foreach ($choices as $cIndex => $choice) {
            if ($choice === '') $errors["q{$i}_choice" . ($cIndex + 1)] = 'Choix manquant à la question ' . ($i + 1) . '.';
        }
        if ($answerPosition === '') {
            $errors["q{$i}_answer"] = 'Sélectionnez la bonne réponse à la question ' . ($i + 1) . '.';
        } elseif ($answer === '' || !in_array($answer, $choices, true)) {
            $errors["q{$i}_answer"] = 'La bonne réponse doit correspondre à un choix de la question ' . ($i + 1) . '.';
        }

        $questions[] = ['text' => $text, 'choices' => $choices, 'answer' => $answer];
    }

    if (!$errors) {
        $id = createQuizId();
        $quiz = [
            'id' => $id,
            'title' => $title,
            'description' => $description,
            'questions' => $questions,
        ];
        saveQuiz($quiz);
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $createdLink = $scheme . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . dirname($_SERVER['SCRIPT_NAME']) . '/quiz.php?id=' . urlencode($id);
    }
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Créer un quiz - Quizzeo</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<?php require __DIR__ . '/../includes/header.php'; ?>

<main class="shell">
    <?php if ($createdLink): ?>
        <section class="message-card success-card">
            <div class="message-icon" aria-hidden="true">✓</div>
            <span class="eyebrow">Quiz créé</span>
            <h1>Votre quiz est prêt !</h1>
            <p>Partagez ce lien pour permettre à quelqu’un de répondre.</p>
            <div class="share-link"><input type="text" value="<?= e($createdLink) ?>" readonly onclick="this.select()"></div>
            <div class="result-actions">
                <a class="button button-primary" href="<?= e($createdLink) ?>">Voir le quiz</a>
                <a class="button button-secondary" href="index.php">Catalogue</a>
            </div>
        </section>
    <?php else: ?>
        <section class="create-layout">
            <header class="quiz-header">
                <span class="eyebrow">Nouveau quiz</span>
                <h1>Créer un questionnaire</h1>
                <p>Renseignez cinq questions à choix multiples.</p>
            </header>

            <?php if ($errors): ?>
                <div class="alert">
                    <?php foreach ($errors as $error): ?><div><?= e($error) ?></div><?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="post" class="create-form">
                <div class="form-section">
                    <h2>Informations générales</h2>
                    <label>Titre du quiz
                        <input name="title" value="<?= e($_POST['title'] ?? '') ?>" placeholder="Ex. Culture générale">
                    </label>
                    <label>Description
                        <textarea name="description" rows="3" placeholder="Présentez brièvement ce quiz"><?= e($_POST['description'] ?? '') ?></textarea>
                    </label>
                </div>

                <?php for ($i = 0; $i < 5; $i++): ?>
                    <fieldset class="form-section question-editor">
                        <legend><span class="question-number"><?= $i + 1 ?></span> Question <?= $i + 1 ?></legend>
                        <label>Énoncé
                            <input name="q<?= $i ?>_text" value="<?= e($_POST["q{$i}_text"] ?? '') ?>" placeholder="Saisissez votre question">
                        </label>
                        <div class="choice-grid">
                            <?php for ($c = 1; $c <= 3; $c++): ?>
                                <label>Choix <?= $c ?>
                                    <input name="q<?= $i ?>_choice<?= $c ?>" value="<?= e($_POST["q{$i}_choice{$c}"] ?? '') ?>" placeholder="Réponse <?= $c ?>">
                                </label>
                            <?php endfor; ?>
                        </div>
                        <label>Bonne réponse
                            <select name="q<?= $i ?>_answer">
                                <option value="">Sélectionnez le choix correct</option>
                                <option value="choice1" <?= (($_POST["q{$i}_answer"] ?? '') === 'choice1') ? 'selected' : '' ?>>Choix 1</option>
                                <option value="choice2" <?= (($_POST["q{$i}_answer"] ?? '') === 'choice2') ? 'selected' : '' ?>>Choix 2</option>
                                <option value="choice3" <?= (($_POST["q{$i}_answer"] ?? '') === 'choice3') ? 'selected' : '' ?>>Choix 3</option>
                            </select>
                        </label>
                    </fieldset>
                <?php endfor; ?>

                <button class="button button-primary submit-button" type="submit">Créer et partager <span aria-hidden="true">→</span></button>
            </form>
        </section>
    <?php endif; ?>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
