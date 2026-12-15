<?php
//! CONFIG
require_once __DIR__ . "/database/config.php";

//! TRAITEMENTS
$score = 0;
$questions = [];
$reponses = [];
$quiz = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $quizId = $_POST["quiz_id"] ?? "";
    $reponses = $_POST["reponses"] ?? [];
    $pseudo = trim($_POST["pseudo"] ?? "");

    $select = $pdo->prepare("SELECT * FROM quiz WHERE id = :id");
    $select->execute([":id" => $quizId]);
    $quiz = $select->fetch(PDO::FETCH_ASSOC);

    if ($quiz !== false) {
        $select = $pdo->prepare("SELECT * FROM questions WHERE quiz_id = :id");
        $select->execute([":id" => $quiz["id"]]);
        $questions = $select->fetchAll(PDO::FETCH_ASSOC);

        //? Je compare chaque réponse donnée avec la bonne réponse
        foreach ($questions as $question) {
            if (isset($reponses[$question["id"]]) && $reponses[$question["id"]] === $question["bonne_reponse"]) {
                $score++;
            }
        }

        // Enregistrement du score en base SQLite (table `scores`)
        $pseudoFinal = $pseudo !== "" ? mb_substr($pseudo, 0, 30) : "Anonyme";
        $stmt = $pdo->prepare(
            "INSERT INTO scores (pseudo, score) VALUES (:pseudo, :score)"
        );
        $stmt->execute([
            ":pseudo" => $pseudoFinal,
            ":score"  => $score,
        ]);
    }
}

//! AFFICHAGE
include_once PROJECT_ROOT . "/include/navbar.php";

if ($quiz === false) {
    echo "<p>Aucun résultat à afficher, passe d'abord un quiz</p>";
    echo "<a href='" . BASE_URL . "/index.php'>Retour à l'accueil</a>";
} else {
    echo "<h1>Résultat : " . htmlspecialchars($quiz["titre"]) . "</h1>";
    echo "<p>Ton score : " . $score . " / " . count($questions) . "</p>";

    foreach ($questions as $question) {
        $donnee = $reponses[$question["id"]] ?? "";
        $bonne = $question["bonne_reponse"];

        echo "<div class='question'>";
        echo "<p>" . htmlspecialchars($question["question"]) . "</p>";

        if ($donnee === $bonne) {
            echo "<p class='juste'>Bonne réponse</p>";
        } else {
            echo "<p class='faux'>Mauvaise réponse</p>";
            echo "<p>La bonne réponse était : " . htmlspecialchars($question["choix_" . $bonne]) . "</p>";
        }
        echo "</div>";
    }

    echo "<a href='" . BASE_URL . "/quiz.php?id=" . $quiz["id"] . "'>Recommencer</a>";
}

include_once PROJECT_ROOT . "/include/footer.php";
?>