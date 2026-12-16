<?php
require_once __DIR__ . '/../includes/get_session.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../src/styles/components.css">
    <link rel="stylesheet" href="../src/styles/infopage.css">
    <title>Match Info</title>
</head>
<body>
    <nav>
            <?php include '../includes/header.php'; 
          include '../includes/account_button.php'; ?>
    </nav>
    <main>
        <?php include_once '../includes/side-bars.php'; ?>
        <section id="mainContent">
            <h1 id="pageTitle">MATCH INFO</h1>
            <div id="infoSection">
                <div id="viewerSection">
                    <h2>MATCHUP</h2>
                    <img src="../src/images/assets/matchsim_example.png" alt="">
                    <div id="viewerText">
                        <div></div>
                        <p>Match Simulator! The main attraction of this website, the component where I spent damn near most of the developing time on. 
                            Here you'll find the team picker & the match outcome.</p>
                        <p>TEAM PICKER</p>
                        <p>In these two parallel boxes you'll pick two teams to match up against eachother, be warned you can't pick the same team twice!</p>
                        <p style="width: 37%;">MATCH OUTCOME</p>
                        <p>Here you'll find how the match went, after clicking on the "MatchUp" button it'll instantly simulate the match between the two teams, 
                            after which you'll find which team work, the mvp of the match, and other statistics!</p>
                        <p style="background-color: unset;"></p>
                        <p></p>
                    </div>
                </div>
                <div id="builderSection">
                    <h2>MATCH HISTORY</h2>
                    <img src="../src/images/assets/matchhistory_example.png" alt="">
                    <div id="builderText">
                        <div></div>
                        <p>This page represents matches that've been played, whether by you or other users. 
                            If you're feeling a bit nostalgic you can view them on the match history page.</p>
                        <p style="width:36%;">MATCH COLUMNS</p>
                        <p>Quite straight forward, these denote what kind of information the statistics/rows under them are displaying.</p>
                        <p style="width:30%;">MATCH STATS</p>
                        <p>The details of each match; Winners, losers, MVPs, all of that. Take notice that the matches are displayed in descending recency.</p>
                        <p></p>
                        <p></p>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <?php include_once '../includes/footer.php'; ?>
</body>

<script type="module" src="../src/scripts/redirectScript.js"></script>

</html>