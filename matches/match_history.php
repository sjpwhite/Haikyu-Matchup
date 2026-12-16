<?php
require_once __DIR__ . '/../includes/get_session.php';

if(!isset($_SESSION['user_id'])) {
    header('Location: /register_or_login.php');
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../src/styles/components.css">
    <link rel="stylesheet" href="../src/styles/matchhistory.css">
    <title>Match History</title>
</head>
<body>
    <nav>
            <?php include '../includes/header.php'; 
          include '../includes/account_button.php'; ?>
    </nav>
    <main>
        <?php include_once '../includes/side-bars.php'; ?>
        <section id="mainContent">
            <h1>MATCH HISTORY</h1>
            <section id="matchHistory">
                <div id="matchStats">
                    <p>ID</p>
                    <p>WINNER</p>
                    <p>LOSER</p>
                    <p>WINNER SETS</p>
                    <p>LOSER SETS</p>
                    <p>MVP</p>
                    <p>DATE</p>
                </div>
                <div id="matches">
                    <?php

                    require_once __DIR__ . "/../includes/db.php";

                    $matchQuery = $pdo->prepare(
                        "SELECT matches.match_id,
                        winner.team_name AS winner_name,
                        loser.team_name AS loser_name,
                        matches.winner_score,
                        matches.loser_score,
                        characters.name AS mvp_name,
                        DATE(matches.match_date) AS match_date
                        FROM matches
                        JOIN teams AS winner
                        ON matches.winner_id = winner.team_id
                        JOIN teams AS loser
                        ON matches.loser_id = loser.team_id
                        JOIN characters
                        ON matches.mvp_id = characters.char_id
                        ORDER BY matches.match_id DESC;"
                    );

                    $matchQuery->execute();

                    $matches = $matchQuery->fetchAll(PDO::FETCH_ASSOC);

                    foreach($matches as $match) { ?>
                        <div class="matchIteration" id="match<?=$match['match_id'];?>">
                            <?php

                            foreach($match as $column => $value) { ?>
                                <p class="<?= $column;?>"><?= htmlspecialchars((string)$value); ?></p>
                            <?php } ?>
                        </div>
                    <?php } ?>
                </div>
            </section>
        </section>
    </main>
    <?php include_once '../includes/footer.php'; ?>
</body>

<script type="module" src="../src/scripts/redirectScript.js"></script>

</html>