<?php

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/get_session.php';

$charID = $_GET['char_id'];

$stmt = $pdo->prepare(
    "SELECT characters.*,
    teams.team_name,
    teams.color,
    users.username
    FROM characters
    LEFT JOIN team_characters
    ON characters.char_id = team_characters.char_id
    LEFT JOIN teams
    ON team_characters.team_id = teams.team_id
    LEFT JOIN users
    ON characters.user_id = users.user_id
    WHERE characters.char_id = :id"
);

$stmt->bindValue(':id', $charID);

$stmt->execute();

$char = $stmt->fetch(PDO::FETCH_ASSOC);

if (
    (int) $char['user_id'] !== (int) $_SESSION['user_id'] &&
    (int) $char['user_id'] !== 2
) {
    http_response_code(403);
    exit;
}

header('Content-type: application/json');

echo json_encode($char);
?>