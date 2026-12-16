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
    <link rel="stylesheet" href="../src/styles/teamlists.css">
    <title>All Teams</title>
</head>
<body>
    <nav>
            <?php include '../includes/header.php'; 
          include '../includes/account_button.php'; ?>
    </nav>
    <main>
        <?php include '../includes/side-bars.php'; ?>
        <section id="mainContent">
            <h2 id="pageTitle">ALL TEAMS</h2>
            <div id="teamOverview">
                <div id="teamViewer">
                    <div id="teamCourt">
                        <div id="halfCourt">
                            <?php 

                            for($i = 0; $i < 7; $i++) {?>
                                <div id="playerSector<?php echo $i; ?>" class="playerSection">
                                    <img <?php if ($i === 6) { echo "hidden";}; ?> id="player<?php echo $i; ?>" class="playerIcon" src="" alt="">
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                    <div id="teamInfo">
                        <div id="infoBanner">
                            <h2>KOGANE</h2>
                        </div>
                        <div id="logoAndRating">
                            <img src="../src/images/team_images/custom/kogane.png" alt="team logo">
                            <p>99</p>
                        </div>
                        <div id="teamLocation">
                            <p>United Kingdom, London</p>
                        </div>
                        <div id="teamLeague">
                            <p>Roblox Volleyball League</p>
                        </div>
                        <div id="teamPlayers">
                            <div>
                                <p id="captain" class="playerNames">Fredaricodoomberry12</p>
                                <p class="playerTitle">CAPTAIN</p>
                            </div>
                            <div>
                                <p class="playerNames">Kourai</p>
                                <p class="playerTitle">CAPTAIN</p>
                            </div>
                            <div>
                                <p class="playerNames">mania_kz</p>
                                <p class="playerTitle">CAPTAIN</p>
                            </div>
                            <div>
                                <p class="playerNames">Thanhnam12</p>
                                <p class="playerTitle">CAPTAIN</p>
                            </div>
                            <div>
                                <p class="playerNames">motivcc</p>
                                <p class="playerTitle">CAPTAIN</p>
                            </div>
                            <div id='lastName'>
                                <p class="playerNames" id="thingname">MinecraftLover262</p>
                                <p class="playerTitle">CAPTAIN</p>
                            </div>
                            <div id='liberoName'>
                                <p hidden class="playerNames" id="libero">Libero</p>
                                <p hidden class="playerTitle">LIBERO</p>
                            </div>
                        </div>
                        <div id="teamAuthor">
                            <p>©Irrnok</p>
                        </div>
                    </div>
                </div>
                <div id="teamPicker">
                    <div id="teamList">
                        <div id="pickerTitle">
                            <h1>TEAM PICKER</h1>
                        </div>

                        <div id="outlineOne"></div>
                        <div id="outlineTwo"></div>
                        <div id="outlineThree"></div>

                        <div id="pickerList">
                            <div id="haikyuuTeams"><p>HAIKYU!!</p></div>
                            <div id="presetLeagues">
                                <?php

                                require_once __DIR__ . '/../includes/db.php';

                                $presetLeagueStatement = $pdo->prepare(
                                    "SELECT league
                                    FROM teams 
                                    WHERE user_id = 2
                                    GROUP BY league;");

                                $presetLeagueStatement->execute();

                                $haikyuLeagues = $presetLeagueStatement->fetchAll(PDO::FETCH_ASSOC);
                                

                                $presetTeamStatement = $pdo->prepare(
                                    "SELECT team_id,
                                    league,
                                    team_name,
                                    color,
                                    logo
                                    FROM teams
                                    WHERE user_id = 2
                                    ORDER BY team_id;"
                                );

                                $presetTeamStatement->execute();

                                $presetTeams = $presetTeamStatement->fetchAll(PDO::FETCH_ASSOC);

                                foreach($haikyuLeagues as $hLeague) { ?>
                                    <div class="leagueContainer" id="<?php echo $hLeague['league'];?>Container">
                                        <div class="leagueBanner"><p><?php echo $hLeague['league']; ?></p></div>
                                        <div class="leagueTeams">
                                            <?php foreach ($presetTeams as $presetTeam) { ?>
                                            <?php if ($presetTeam['league'] === $hLeague['league']) {?>
                                                    <div class="teamContainer"id="<?php echo $presetTeam['team_id'];?>">

                                                        <img class='teamIcon' style="border: 5px solid <?php echo $presetTeam['color'];?>;"
                                                        src="../src/images/team_images/preset/<?php echo str_replace(' ', '', strtolower($presetTeam['logo']));?>"
                                                         alt="team Icon">
                                                    </div><?php } }?>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                            <div id="customTeams"><p>CUSTOM</p></div>
                            <div id="customLeagues">
                                <?php

                                require_once __DIR__ . '/../includes/db.php';

                                $customLeagueStatement = $pdo->prepare(
                                    "SELECT league
                                    FROM teams 
                                    WHERE user_id != 2
                                    GROUP BY league;");

                                $customLeagueStatement->execute();

                                $customLeagues = $customLeagueStatement->fetchAll(PDO::FETCH_ASSOC);
                                

                                $customTeamStatement = $pdo->prepare(
                                    "SELECT team_id,
                                    league,
                                    team_name,
                                    color,
                                    logo
                                    FROM teams
                                    WHERE user_id = :user_id
                                    ORDER BY team_id;"
                                );

                                $customTeamStatement->bindValue(":user_id", $_SESSION['user_id']);

                                $customTeamStatement->execute();

                                $customTeams = $customTeamStatement->fetchAll(PDO::FETCH_ASSOC);

                                foreach($customLeagues as $cLeague) { ?>
                                    <div class="leagueContainer" id="<?php echo $cLeague['league'];?>Container">
                                        <div class="leagueBanner"><p><?php echo $cLeague['league']; ?></p></div>
                                        <div class="leagueTeams">
                                            <?php foreach ($customTeams as $customTeam) { ?>
                                            <?php if ($customTeam['league'] === $cLeague['league']) {?>
                                                    <div class="teamContainer"id="<?php echo $customTeam['team_id'];?>">

                                                        <img class='teamIcon' style="border: 5px solid <?php echo $customTeam['color'];?>;"
                                                        src="../src/images/team_images/custom/<?php echo str_replace(' ', '', strtolower($customTeam['logo']));?>"
                                                         alt="team Icon">
                                                    </div><?php } }?>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <?php include '../includes/footer.php'; ?>

    <script type="module">
    import { switchPage } from '../src/scripts/redirectScript.js';
    import { selectTeam } from '../src/scripts/select_team.js';

    import { courtSwitch } from '../src/scripts/select_team.js';
    import { nameSwitch } from '../src/scripts/select_team.js';

    document.querySelectorAll('.teamContainer').forEach(button => {
        button.addEventListener('click', selectTeam);
    });

    document.getElementById('playerSector0').addEventListener('click', courtSwitch);
    document.getElementById('playerSector6').addEventListener('click', courtSwitch);


    document.getElementById('lastName').addEventListener('click', nameSwitch);
    document.getElementById('liberoName').addEventListener('click', nameSwitch);
    </script>
</body>
</html>