<?php
header("Content-Type: application/json; charset=utf-8");
require_once __DIR__ . "/database/config.php";

try {
    $stmt = $pdo->query(
        "SELECT pseudo, score, created_at
         FROM scores
         ORDER BY score DESC, created_at ASC, id ASC
         LIMIT 3"
    );
    $top3 = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "top3" => $top3
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        "error" => "Impossible de récupérer le classement."
    ], JSON_UNESCAPED_UNICODE);
}