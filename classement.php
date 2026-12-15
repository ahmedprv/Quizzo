<?php
require_once __DIR__ . "/database/config.php";

$stmt = $pdo->query(
    "SELECT pseudo, score
     FROM scores
     ORDER BY score DESC, created_at ASC, id ASC
     LIMIT 3"
);
$classement = $stmt->fetchAll(PDO::FETCH_ASSOC);

include_once PROJECT_ROOT . "/include/navbar.php";
?>

<center class="classement">
    <h2>Classement</h2>
    <ol id="top3-list">
        <?php if (!empty($classement)): ?>
            <?php foreach (array_slice($classement, 0, 3) as $index => $joueur): ?>
                <li>
                    <span><?php echo $index + 1; ?>.</span>
                    <span><?php echo htmlspecialchars($joueur["pseudo"], ENT_QUOTES, "UTF-8"); ?></span>
                    <strong><?php echo (int) $joueur["score"]; ?> pts</strong>
                </li>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Aucun score pour le moment.</p>
        <?php endif; ?>
    </ol>
</center>
</div>
<?php
include_once PROJECT_ROOT . "/include/footer.php";
?>