 <?php
//! CONFIG
require_once __DIR__."/database/config.php";

//! TRAITEMENTS
$titre = "";
$erreurs = [];
$questionsSaisies = [];

if($_SERVER["REQUEST_METHOD"] === "POST"){
    $titre = trim($_POST["titre"] ?? "");

    if($titre === ""){
        $erreurs[] = "Le titre est obligatoire";
    }

    //? Je lis les 3 questions une par une
    for($i = 0; $i < 3; $i++){
        $q = [
            "question" => trim($_POST["questions"][$i]["question"] ?? ""),
            "a" => trim($_POST["questions"][$i]["a"] ?? ""),
            "b" => trim($_POST["questions"][$i]["b"] ?? ""),
            "c" => trim($_POST["questions"][$i]["c"] ?? ""),
            "bonne" => $_POST["questions"][$i]["bonne"] ?? "",
        ];

        if($q["question"] === "" || $q["a"] === "" || $q["b"] === "" || $q["c"] === ""){
            $erreurs[] = "Question ".($i + 1)." : remplis tous les champs";
        }

        if($q["bonne"] !== "a" && $q["bonne"] !== "b" && $q["bonne"] !== "c"){
            $erreurs[] = "Question ".($i + 1)." : choisis la bonne réponse";
        }

        $questionsSaisies[] = $q;
    }

    //? Pas d'erreur : j'enregistre puis je retourne sur l'accueil
    if(count($erreurs) === 0){
        $insert = $pdo->prepare("INSERT INTO quiz (titre, perso) VALUES (:titre, 1)");
        $insert->execute([":titre" => $titre]);
        $quizId = $pdo->lastInsertId();

        $insert = $pdo->prepare("INSERT INTO questions (quiz_id, question, choix_a, choix_b, choix_c, bonne_reponse)
            VALUES (:quiz_id, :question, :a, :b, :c, :bonne)");

        foreach($questionsSaisies as $q){
            $insert->execute([
                ":quiz_id" => $quizId,
                ":question" => $q["question"],
                ":a" => $q["a"],
                ":b" => $q["b"],
                ":c" => $q["c"],
                ":bonne" => $q["bonne"],
            ]);
        }

        header("Location: ".BASE_URL."/index.php");
        exit;
    }
}

//! AFFICHAGE
include_once PROJECT_ROOT."/include/navbar.php";

echo "<h1>Créer mon quiz</h1>";

foreach($erreurs as $erreur){
    echo "<p class='faux'>".$erreur."</p>";
}
?>
<form action="" method="post">
    <label for="titre">Titre du quiz</label>
    <input type="text" name="titre" id="titre" value="<?php echo htmlspecialchars($titre); ?>">

    <?php for($i = 0; $i < 3; $i++){ ?>
    <fieldset class="question">
        <legend>Question <?php echo $i + 1; ?></legend>

        <input type="text" name="questions[<?php echo $i; ?>][question]" placeholder="Ta question"
            value="<?php echo htmlspecialchars($questionsSaisies[$i]["question"] ?? ""); ?>">

        <?php foreach(["a", "b", "c"] as $lettre){ ?>
        <label>
            Choix <?php echo strtoupper($lettre); ?> :
            <input type="text" name="questions[<?php echo $i; ?>][<?php echo $lettre; ?>]"
                value="<?php echo htmlspecialchars($questionsSaisies[$i][$lettre] ?? ""); ?>">
            <input type="radio" name="questions[<?php echo $i; ?>][bonne]" value="<?php echo $lettre; ?>"
                <?php if(($questionsSaisies[$i]["bonne"] ?? "") === $lettre){ echo "checked"; } ?>>
            bonne réponse
        </label>
        <?php } ?>
    </fieldset>
    <?php } ?>

    <input type="submit" value="Enregistrer mon quiz">
</form>
<?php
include_once PROJECT_ROOT."/include/footer.php";