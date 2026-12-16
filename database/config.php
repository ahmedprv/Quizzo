<?php

define("PROJECT_ROOT",dirname(__DIR__));
define("BASE_URL","/Quizzo");
define("DB_PATH",__DIR__."/quizzeo.sqlite");

//? Connexion à ma base SQLite
$pdo = new PDO("sqlite:".DB_PATH);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

//exec est une méthode de PDO qui envoie une requête SQL à la base de données et l'exécute directement
$pdo->exec("CREATE TABLE IF NOT EXISTS quiz (
    id INTEGER PRIMARY KEY,
    titre TEXT NOT NULL,
    perso INTEGER NOT NULL DEFAULT 0
)");

$pdo->exec("CREATE TABLE IF NOT EXISTS questions (
    id INTEGER PRIMARY KEY,
    quiz_id INTEGER NOT NULL,
    question TEXT NOT NULL,
    choix_a TEXT NOT NULL,
    choix_b TEXT NOT NULL,
    choix_c TEXT NOT NULL,
    bonne_reponse TEXT NOT NULL
)");

//? Je remplis la base uniquement si elle est vide
$nbQuiz = $pdo->query("SELECT COUNT(*) FROM quiz")->fetchColumn();

if($nbQuiz == 0){
    $pdo->exec("INSERT INTO quiz (id, titre) VALUES (1, 'Quiz PHP'), (2, 'Quiz HTML')");

   $questions = [
    [1, "Où s'exécute PHP ?", "Dans le navigateur", "Sur le serveur", "Dans la base de données", "b"],
    [1, "Quelle fonction protège l'affichage d'un texte saisi ?", "htmlspecialchars()", "trim()", "count()", "a"],
    [1, "Quel tableau contient les données d'un formulaire en POST ?", "\$_GET", "\$_SERVER", "\$_POST", "c"],
    [1, "À quoi sert PHP ?", "À générer des pages web dynamiques", "À styliser une page", "À stocker des images", "a"],
    [1, "Quel symbole commence le nom d'une variable en PHP ?", "#", "\$", "@", "b"],
    [2, "Quelle balise sert à créer un lien ?", "<a>", "<p>", "<ul>", "a"],
    [2, "Quel attribut donne le nom d'un champ envoyé au serveur ?", "id", "name", "class", "b"],
    [2, "Quelle balise contient le titre principal de la page ?", "<footer>", "<nav>", "<h1>", "c"],
    [2, "Quelle balise crée une liste à puces ?", "<ol>", "<ul>", "<br>", "b"],
    [2, "Quelle balise sert à insérer une image ?", "<img>", "<src>", "<image>", "a"],
];

    $insert = $pdo->prepare("INSERT INTO questions (quiz_id, question, choix_a, choix_b, choix_c, bonne_reponse)
        VALUES (:quiz_id, :question, :a, :b, :c, :bonne)");

    foreach($questions as $q){
        $insert->execute([
            ":quiz_id" => $q[0],
            ":question" => $q[1],
            ":a" => $q[2],
            ":b" => $q[3],
            ":c" => $q[4],
            ":bonne" => $q[5],
        ]);
    }
}

$pdo->exec("
    CREATE TABLE IF NOT EXISTS scores (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        pseudo TEXT NOT NULL,
        score INTEGER NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )
");