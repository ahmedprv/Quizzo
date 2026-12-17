<?php
//! CONFIG
require_once __DIR__."/database/config.php";

// TRAITEMENTS
// Suppression d'un quiz créé par un visiteur
if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["supprimer_id"])){
    $delete = $pdo->prepare("DELETE FROM quiz WHERE id = :id AND perso = 1");
    $delete->execute([":id" => $_POST["supprimer_id"]]);

    //? Si le quiz a bien été supprimé, je supprime ses questions
    if($delete->rowCount() > 0){
        $delete = $pdo->prepare("DELETE FROM questions WHERE quiz_id = :id");
        $delete->execute([":id" => $_POST["supprimer_id"]]);
    }

    header("Location: ".BASE_URL."/index.php");
    exit;
}

$select = $pdo->query("SELECT * FROM quiz");
$listeQuiz = $select->fetchAll(PDO::FETCH_ASSOC);

$stmtClassement = $pdo->query(
    "SELECT pseudo, score
     FROM scores
     ORDER BY score DESC, created_at ASC, id ASC
     LIMIT 3"
);
$classement = $stmtClassement->fetchAll(PDO::FETCH_ASSOC);

//! AFFICHAGE
include_once PROJECT_ROOT."/include/navbar.php";
?>
<div class="bloc-classement">
<div class="colonne-gauche">
<h1>Bienvenue</h1>
<p>Voici les quizzes disponibles :</p>

<ul>
    <?php foreach($listeQuiz as $quiz){ ?>
    <li>
        <a href="<?php echo BASE_URL; ?>/quiz.php?id=<?php echo $quiz["id"]; ?>">
            <?php echo htmlspecialchars($quiz["titre"]); ?>
        </a>

        <?php if($quiz["perso"] == 1){ ?>
        <form action="" method="post" class="supprimer" onsubmit="return confirm('Supprimer ce quiz ?');">
            <input type="hidden" name="supprimer_id" value="<?php echo $quiz["id"]; ?>">
            <input type="submit" value="Supprimer">
        </form>
        <?php } ?>
    </li>
    <?php } ?>
    <li><a href="<?php echo BASE_URL; ?>/create_quiz.php">Créer un quiz</a></li>
</ul>

<aside class="classement">
    <h2>Classement</h2>
    <ol id="top3-list">
        <?php if (!empty($classement)): ?>
            <?php foreach ($classement as $joueur): ?>
                <li>
                    <span><?php echo htmlspecialchars($joueur["pseudo"], ENT_QUOTES, "UTF-8"); ?></span>
                    <strong><?php echo (int) $joueur["score"]; ?> pts</strong>
                </li>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Aucun score pour le moment.</p>
        <?php endif; ?>
    </ol>
</aside>
</div>

<img src="<?php echo BASE_URL; ?>/image/midlogo.png" alt="Logo Quizzeo" class="midlogo">
</div>
<?php
include_once PROJECT_ROOT."/include/footer.php";
?>
