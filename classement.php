<?php
require_once __DIR__."/database/config.php";
?>

<center class="classement">
        <h2>Classement</h2>
        <?php if (!empty($classement)): ?>
            <ol>
                <?php foreach ($classement as $index => $joueur): ?>
                    <li>
                        <span><?php echo $index + 1; ?>.</span>
                        <span><?php echo htmlspecialchars($joueur["pseudo"]); ?></span>
                        <strong><?php echo (int) $joueur["score"]; ?> pts</strong>
                    </li>
                <?php endforeach; ?>
            </ol>
        <?php else: ?>
            <p>Aucun score pour le moment.</p>
        <?php endif; ?>
        </center>
</div>
<?php
include_once PROJECT_ROOT."/include/footer.php";
