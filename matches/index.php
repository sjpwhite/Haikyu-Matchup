<?php
require_once __DIR__ . '/../includes/get_session.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Matches</title>
    <link rel="stylesheet" href="src/styles/main.css">
    <link rel="stylesheet" href="src/styles/matches.css">
    <link rel="stylesheet" href="src/styles/components.css">
</head>
<body>
    <nav>
        <?php include '../includes/header.php'; ?>
        <?php include '../includes/account_button.php' ?>
    </nav>
    <main>
        <?php include '../includes/side-bars.php'; ?>
        <section id="mainContent">
            <h1 id="pageTitle">MATCHES</h1>
            <section id="sectorButtons">
                <div data-url='/matches/match_sim.php' class="sectorButton" id="matchsim">
                    <p>MATCHUP<p>
                    <div class="sectorImage">
                        <img src="../src/images/assets/matchsim.png">
                    </div>
                </div>
                <div data-url='/matches/match_history.php' class="sectorButton" id="matchhistory">
                    <p>MATCH HISTORY<p>
                    <div class="sectorImage">
                        <img src="../src/images/assets/matchhistory.png">
                    </div>
                </div>
                <div data-url='/matches/match_info.php' class="sectorButton" id="matchinfo">
                    <p>MATCH INFO<p>
                    <div class="sectorImage">
                        <img src="../src/images/assets/matchinfo.png">
                    </div>
                </div>
            </section>
        </section>
    </main>
    </body>
    <?php include '../includes/footer.php'; ?>
    <script type="module">
    import { switchPage } from '../src/scripts/redirectScript.js';

    document.querySelectorAll('.sectorButton').forEach(button => {
        button.addEventListener('click', switchPage);
    });
    </script>
</html>