<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$quizzes = allQuizzes();
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quizzeo - Catalogue</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<?php require __DIR__ . '/../includes/header.php'; ?>

<main class="shell">
    <section class="hero">
        <div>
            <span class="eyebrow">Apprendre autrement</span>
            <h1>Prêt à relever le défi ?</h1>
            <p>Choisis un quiz, réponds aux questions et découvre immédiatement ton score.</p>
        </div>
        <div class="hero-mark" aria-hidden="true">Q</div>
    </section>

    <section class="catalogue" aria-labelledby="catalogue-title">
        <div class="section-heading">
            <div>
                <span class="eyebrow">Catalogue</span>
                <h2 id="catalogue-title">Quiz disponibles</h2>
            </div>
            <span class="quiz-count"><?= count($quizzes) ?> quiz</span>
        </div>

        <div class="quiz-grid">
            <?php foreach ($quizzes as $quiz): ?>
                <article class="quiz-card">
                    <div class="card-accent"></div>
                    <div class="card-icon" aria-hidden="true"><?= strtoupper(substr($quiz['title'], 0, 1)) ?></div>
                    <div class="card-content">
                        <h3><?= e($quiz['title']) ?></h3>
                        <p><?= e($quiz['description']) ?></p>
                        <div class="card-meta">
                            <span>5 questions</span>
                            <span>Env. 3 min</span>
                        </div>
                        <a class="button button-primary" href="quiz.php?id=<?= e($quiz['id']) ?>">
                            Commencer le quiz
                            <span aria-hidden="true">→</span>
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
