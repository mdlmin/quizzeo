<?php

$starterQuizzes = [
    [
        'id' => 'php',
        'title' => 'Les bases de PHP',
        'description' => 'Testez vos connaissances sur les variables, les tableaux et les fonctions.',
        'questions' => [
            ['text' => 'Quel symbole précède les variables PHP ?', 'choices' => ['#', '$', '@'], 'answer' => '$'],
            ['text' => 'Quelle fonction affiche du texte en PHP ?', 'choices' => ['print()', 'echo', 'Les deux'], 'answer' => 'Les deux'],
            ['text' => 'Comment démarre un tableau dans PHP ?', 'choices' => ['[]', 'array()', 'Les deux'], 'answer' => 'Les deux'],
            ['text' => 'Quelle superglobale contient les données POST ?', 'choices' => ['$_POST', '$_GET', '$_REQUEST'], 'answer' => '$_POST'],
            ['text' => 'Quel mot-clé déclare une fonction ?', 'choices' => ['func', 'def', 'function'], 'answer' => 'function'],
        ],
    ],
    [
        'id' => 'html',
        'title' => 'HTML & CSS',
        'description' => 'Explorez les fondamentaux du langage web et des interfaces modernes.',
        'questions' => [
            ['text' => 'Quelle balise crée un lien ?', 'choices' => ['<link>', '<a>', '<href>'], 'answer' => '<a>'],
            ['text' => 'Quel attribut relie un label à un champ ?', 'choices' => ['for', 'name', 'id'], 'answer' => 'for'],
            ['text' => 'Quelle propriété CSS change la couleur ?', 'choices' => ['font', 'color', 'background'], 'answer' => 'color'],
            ['text' => 'Quelle unité est relative à la taille du texte ?', 'choices' => ['px', 'em', 'cm'], 'answer' => 'em'],
            ['text' => 'Quelle balise représente un contenu principal ?', 'choices' => ['<section>', '<main>', '<article>'], 'answer' => '<main>'],
        ],
    ],
];

$privateDir = dirname(__DIR__) . '/private';
$quizFile = $privateDir . '/quizzes.json';

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function allQuizzes() {
    global $starterQuizzes, $quizFile;
    $custom = [];
    if (is_file($quizFile)) {
        $decoded = json_decode(file_get_contents($quizFile), true);
        if (is_array($decoded)) $custom = $decoded;
    }
    return array_merge($starterQuizzes, $custom);
}

function findQuiz($id) {
    foreach (allQuizzes() as $quiz) {
        if ($quiz['id'] === $id) return $quiz;
    }
    return null;
}

function calculateScore($quiz, $answers) {
    $score = 0;
    foreach ($quiz['questions'] as $index => $question) {
        if (($answers[$index] ?? null) === $question['answer']) $score++;
    }
    return ['score' => $score, 'total' => count($quiz['questions'])];
}

function createQuizId() {
    return 'quiz_' . bin2hex(random_bytes(5));
}

function saveQuiz($quiz) {
    global $quizFile;
    $privateDir = dirname($quizFile);
    if (!is_dir($privateDir)) mkdir($privateDir, 0755, true);
    $custom = [];
    if (is_file($quizFile)) {
        $decoded = json_decode(file_get_contents($quizFile), true);
        if (is_array($decoded)) $custom = $decoded;
    }
    $custom[] = $quiz;
    file_put_contents($quizFile, json_encode($custom, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
}
