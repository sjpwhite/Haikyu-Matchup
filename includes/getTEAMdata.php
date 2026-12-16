<?php

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/get_session.php';

$teamID = $_GET['team_id'];

$stmt = $pdo->prepare(
    "SELECT teams.*,
    team_characters.char_id,
    team_characters.captain,
    characters.*,
    teams.user_id AS team_user_id,
    users.user_id AS user_user_id,
    characters.user_id AS char_user_id,
    users.username
    FROM teams
    JOIN team_characters
    ON teams.team_id = team_characters.team_id
    JOIN characters
    ON team_characters.char_id = characters.char_id
    LEFT JOIN users
    ON teams.user_id = users.user_id
    WHERE teams.team_id = :id"
);

$stmt->bindValue(':id', $teamID);

$stmt->execute();

$team = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (
    (int) $team[0]['team_user_id'] !== (int) $_SESSION['user_id'] &&
    (int) $team[0]['team_user_id'] !== 2
) {
    http_response_code(403);
    exit;
}

header('Content-type: application/json');

echo json_encode($team);
?>