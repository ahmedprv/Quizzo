<?php
//! CONFIG
require_once __DIR__."/database/config.php";

//! TRAITEMENTS
$select = $pdo->query("SELECT * FROM quiz");
$listeQuiz = $select->fetchAll(PDO::FETCH_ASSOC);

//! AFFICHAGE
include_once PROJECT_ROOT."/include/navbar.php";
?>
<h1>Bienvenue sur Quizzeo</h1>
<p>Choisis un quiz pour commencer :</p>

<ul>
    <?php foreach($listeQuiz as $quiz){ ?>
    <li>
        <a href="<?php echo BASE_URL; ?>/quiz.php?id=<?php echo $quiz["id"]; ?>">
            <?php echo htmlspecialchars($quiz["titre"]); ?>
        </a>
    </li>
    <?php } ?>

        <li><p><a href="<?php echo BASE_URL; ?>/create_quiz.php">Créer un quiz</a></p></li>
</ul>
<?php
include_once PROJECT_ROOT."/include/footer.php";