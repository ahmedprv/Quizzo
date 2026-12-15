<?php
//! CONFIG
require_once __DIR__."/database/config.php";

//! TRAITEMENTS
$id = $_GET["id"] ?? ""; 

$select = $pdo->prepare("SELECT * FROM quiz WHERE id = :id");
$select->execute([":id" => $id]);
$quiz = $select->fetch(PDO::FETCH_ASSOC);

$questions = [];

//? Si le quiz n'existe pas on envoie un 404 avant le HTML
if($quiz === false){
    http_response_code(404);
}else{
    $select = $pdo->prepare("SELECT * FROM questions WHERE quiz_id = :id");
    $select->execute([":id" => $quiz["id"]]);
    $questions = $select->fetchAll(PDO::FETCH_ASSOC);
}

//! AFFICHAGE
include_once PROJECT_ROOT."/include/navbar.php";

if($quiz === false){
    echo "<p>Ce quiz n'existe pas</p>";
}else{
    echo "<h1>".htmlspecialchars($quiz["titre"])."</h1>";
?>
<form action="<?php echo BASE_URL; ?>/resultat.php" method="post" id="formQuiz">
    <input type="hidden" name="quiz_id" value="<?php echo $quiz["id"]; ?>">

    
    <div class="champ-pseudo">
        <label for="pseudo">Ton pseudo :</label>
        <input type="text" id="pseudo" name="pseudo" maxlength="30" required placeholder="Ex: Lucas">
    </div>

    <?php foreach($questions as $question){ ?>
    <fieldset class="question">
        <legend><?php echo htmlspecialchars($question["question"]); ?></legend>

        <label>
            <input type="radio" name="reponses[<?php echo $question["id"]; ?>]" value="a">
            <?php echo htmlspecialchars($question["choix_a"]); ?>
        </label>
        <label>
            <input type="radio" name="reponses[<?php echo $question["id"]; ?>]" value="b">
            <?php echo htmlspecialchars($question["choix_b"]); ?>
        </label>
        <label>
            <input type="radio" name="reponses[<?php echo $question["id"]; ?>]" value="c">
            <?php echo htmlspecialchars($question["choix_c"]); ?>
        </label>
    </fieldset>
    <?php } ?>

    <input type="submit" value="Voir mon résultat">
</form>
<?php
}

include_once PROJECT_ROOT."/include/footer.php"; 