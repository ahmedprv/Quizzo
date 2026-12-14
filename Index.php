<?php
// La configuration de la page
require_once __DIR__.'/config.php';
require_once PROJECT_ROOT."/fonctions.php";

if(session_status() !== PHP_SESSION_ACTIVE){
    session_start();
}

function lireJson($nom){
    $chemin = PROJECT_ROOT."/data/".$nom.".json";
    if(!file_exists($chemin)){
        return [];
    }
    return json_decode(file_get_contents($chemin), true) ?? [];
}

// Connexion obligatoire (et compte actif)
$utilisateur = null;
foreach(lireJson("users") as $u){
    if($u["id"] === ($_SESSION["user_id"] ?? null)){
        $utilisateur = $u;
    }
}

if($utilisateur === null || !$utilisateur["actif"]){
    $motif = $utilisateur === null ? "" : "?erreur=desactive";
    header("Location: ".BASE_URL."/connexion.php".$motif);
    exit;
}

$role = $utilisateur["role"];

if($role === "admin"){
    header("Location: ".BASE_URL."/admin/index.php");
    exit;
}

$createur = ($role === "ecole" || $role === "entreprise");

// Le traitement des infos
$libelles = ["brouillon" => "En cours d'écriture", "lance" => "Lancé", "termine" => "Terminé"];
$statut = $_GET["statut"] ?? "";
$messagefiltre = "";

if($statut !== "" && !isset($libelles[$statut])){
    $messagefiltre = "Ce statut n'existe pas dans les filtres";
}

$reponses = lireJson("reponses");
$quizfiltres = [];

foreach(lireJson("quizzes") as $quiz){
    $nombre = 0;
    $arepondu = false;
    foreach($reponses as $reponse){
        if($reponse["quiz_id"] === $quiz["id"]){
            $nombre++;
            if($reponse["user_id"] === $utilisateur["id"]){
                $arepondu = true;
            }
        }
    }

    // École/entreprise : ses quiz. Utilisateur : ceux auxquels il a répondu.
    $visible = $createur ? $quiz["proprietaire"] === $utilisateur["id"] : $arepondu;

    if($visible && ($statut === "" || $statut === $quiz["statut"])){
        $quiz["nombre"] = $nombre;
        $quizfiltres[] = $quiz;
    }
}

// L'affichage de la page
include_once PROJECT_ROOT."/fragments/navbar.php";
?>
<h1>Bonjour <?php echo htmlspecialchars($utilisateur["prenom"]); ?></h1>

<?php if($createur){ ?>
    <a href="<?php echo BASE_URL; ?>/quiz/creer.php">Créer un quiz</a>
    <p>
        <a href="?">Tous</a>
        <?php foreach($libelles as $cle => $libelle){ ?>
            | <a href="?statut=<?php echo $cle; ?>"><?php echo $libelle; ?></a>
        <?php } ?>
    </p>
<?php } ?>

<p><?php echo $messagefiltre; ?></p>
<p>Nombre de quiz : <?php echo count($quizfiltres); ?></p>

<ul>
    <?php foreach($quizfiltres as $quiz){ ?>
    <li>
        <?php echo htmlspecialchars($quiz["titre"]); ?>
        <?php if($createur){ ?>
            - <?php echo $libelles[$quiz["statut"]]; ?>
            - <?php echo $quiz["nombre"]; ?> réponse(s)
            <?php if(!$quiz["actif"]){ echo "- Désactivé par l'administrateur"; } ?>
            <a href="<?php echo BASE_URL; ?>/quiz/detail.php?id=<?php echo $quiz["id"]; ?>">Voir la fiche</a>
        <?php } ?>
    </li>
    <?php } ?>
</ul>
<?php
include_once PROJECT_ROOT."/fragments/footer.php";