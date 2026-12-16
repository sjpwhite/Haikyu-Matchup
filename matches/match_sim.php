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
    <link rel="stylesheet" href="../src/styles/matchsim.css">
    <title>MatchUp!!</title>
</head>
<body>
    <nav>
            <?php include '../includes/header.php'; 
          include '../includes/account_button.php'; ?>
    </nav>
    <main>
        <?php include_once '../includes/side-bars.php'; ?>
        <section id="mainContent">
            <h1 id="pageTitle">MATCHUP!!</h1>
            <section id="matchCourt">
                <section id="team1Court">
                    <h2 class="teamTitle" id="team1Name" hidden>KARASUNO</h2>
                    
                    <div id="libero1Spot">
                        <img id="libero1Icon" src="../src/images/char_images/preset/asahi.png" alt="">
                    </div>
                    <section id="team1Picker">
                        <?php 
                        require_once __DIR__ . '/../includes/db.php';

                        $teamsQuery = $pdo->prepare(
                            "SELECT *
                            FROM teams
                            WHERE user_id = :id
                            OR user_id = 2
                            ORDER BY team_id"
                        );

                        $teamsQuery->bindValue(":id", $_SESSION['user_id']);
                        $teamsQuery->execute();

                        $teams = $teamsQuery->fetchAll(PDO::FETCH_ASSOC);

                        foreach($teams as $team) { ?>
                            <div class="teamDiv" id="team1id<?= $team['team_id']; ?>">
                                <img class="teamIcon" src="../src/images/team_images/<?= ($team['user_id'] === 2) ? 'preset/' : 'custom/'; echo $team['logo'];?>" alt="">
                            </div>
                        <?php } ?>

                    </section>
                    <section id="team1Players">
                        <img class="exitButton" src="../src/images/assets/exitbutton.png" alt="">
                        <input type="hidden" id="team1" name="team1" form="matchUp">
                        <?php
                        for($i = 0; $i < 6; $i++) { ?>

                            <div class="teamPlayer" id="t1p<?=$i;?>">
                                <img class="playerIcon" src="../src/images/char_images/preset/asahi.png" alt="">
                            </div>
                        <?php } ?>
                    </section>
                </section>
                <form action="/matches/simulator/simulate.php" method="POST" id="matchUp" hidden></form>
                <section id="team2Court">
                    <h2 class="teamTitle" id="team2Name" hidden>AOBA JOHSAI</h2>
                    <div id="libero2Spot">
                        <img id="libero2Icon" src="../src/images/char_images/preset/asahi.png" alt="">
                    </div>
                    <section id="team2Picker">
                        <?php 
                        require_once __DIR__ . '/../includes/db.php';

                        

                        foreach($teams as $team) { ?>
                            <div class="teamDiv" id="team2id<?= $team['team_id']; ?>">
                                <img class="teamIcon" src="../src/images/team_images/<?= ($team['user_id'] === 2) ? 'preset/' : 'custom/'; echo $team['logo'];?>" alt="">
                            </div>
                        <?php } ?>

                    </section>
                    <section id="team2Players">
                        <img class="exitButton" src="../src/images/assets/exitbutton.png" alt="">
                        <input type="hidden" id="team2" name="team2" form="matchUp">
                        <?php

                        for($i = 0; $i < 6; $i++) { ?>

                            <div class="teamPlayer" id="t2p<?=$i;?>">
                                <img class="playerIcon" src="" alt="">
                            </div>
                        <?php } ?>
                    </section>
                </section>
                <button id="matchSubmit" form="matchUp" type="submit">MATCHUP!</button>
            </section>
            <section id="matchResults">
                <div id="matchWinner">
                    <h2 id="winnerName">KOGANE WINS!</h2>
                    <h3 id="mvpName">MVP: HINATA</h3>
                </div>
                <div id="matchSets">
                </div>
                <div id="matchStats">
                    <p>MOST:</p>
                    <p>PLAYER:</p>
                    <p>#:</p>
                    <div id="statNames">
                        <p>SPIKE KILLS</p>
                        <p>KILL BLOCKS</p>
                        <p>RECEIVES</p>
                        <p>ASSISTS</p>
                        <p>SERVICE ACES</p>
                    </div>
                    <div id="statWinners">
                        <p>Bag</p>
                        <p>STORYOFASOUL</p>
                        <p>STORYOFASOUL</p>
                        <p>STORYOFASOUL</p>
                        <p>STORYOFASOUL</p>
                    </div>
                    <div id="statAmounts">
                        <p>18</p>
                        <p>5</p>
                        <p>25</p>
                        <p>3</p>
                        <p>4</p>
                    </div>
                </div>
            </section>
        </section>
    </main>
    <?php include_once '../includes/footer.php'; ?>
</body>

<script type="module" src="../src/scripts/redirectScript.js"></script>
<script type="module" src="../src/scripts/matchup.js"></script>
</html>