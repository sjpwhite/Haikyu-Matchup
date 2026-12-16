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
                    <img src="../src/images/assets/teamviewer_example.png" alt="">
                    <div id="viewerText">
                        <div></div>
                        <p>In the team viewer pages (Preset, Custom and OR), you'll see three things: a half court, team info, and a team picker.</p>
                        <p>HALF COURT:</p>
                        <p>Displays the players in the team visually, click on the top left character to switch between the 6th player & the libero!</p>
                        <p>TEAM INFO:</p>
                        <p>The hard stats of the teams; You'll find player names, the league the team plays in, and much more!</p>
                        <p>TEAM PICKER:</p>
                        <p style="width:100%;">Choose the team you wish to learn more about in the bottom list!</p>
                    </div>
                </div>
                <div id="builderSection">
                    <h2>MATCH HISTORY</h2>
                    <img src="../src/images/assets/teambuilder_example.png" alt="">
                    <div id="builderText">
                        <div></div>
                        <p>In the team builder page you'll see two main components: A picker, but for characters this time, and the half court again;
                            representing the players you wish to make the team of.
                            
                        </p>
                        <p style="width:50%;">TEAM PLAYERS (COURT)</p>
                        <p>Click a player in the picker, and their picture will end up in one of the icons on the court! The separated icon represents the libero.</p>
                        <p style="width:40%;">CHARACTER PICKER</p>
                        <p>A list displaying all the chooseable characters, mix and match as you please! However there are two rules;</p>
                        <p>1. You may only choose preset characters, or characters you made yourself.</p>
                        <p>2. A team may contain only one libero! Choose wisely.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <?php include_once '../includes/footer.php'; ?>
</body>

<script type="module" src="../src/scripts/redirectScript.js"></script>

</html>