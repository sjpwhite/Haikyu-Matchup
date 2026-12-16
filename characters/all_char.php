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
    <link rel="stylesheet" href="../src/styles/charlists.css">
    <title>Custom Characters</title>
</head>
<body>
    <nav>
            <?php include '../includes/header.php'; 
          include '../includes/account_button.php'; ?>
    </nav>
    <main>
        <?php include '../includes/side-bars.php'; ?>
        <section id="mainContent">
            <h2>ALL CHARACTERS</h2>
            <div id="charOverview">
                <div id="charList">
                    <?php

                    require_once __DIR__ . '/../includes/db.php';

                    $stmt = $pdo->prepare(
                        "SELECT characters.image,
                        characters.char_id,
                        characters.user_id,
                        CASE
                            WHEN COUNT(team_characters.team_id) = 0 THEN '#555555'
                            WHEN COUNT(team_characters.team_id) > 1 THEN '#BCBCBE'
                            ELSE MIN(teams.color)
                        END AS color
                        FROM characters 
                        LEFT JOIN team_characters
                            ON characters.char_id = team_characters.char_id
                        LEFT JOIN teams
                            ON team_characters.team_id = teams.team_id
                        WHERE characters.user_id = 2
                        OR characters.user_id = :id
                        GROUP BY characters.char_id
                        ORDER BY characters.char_id");

                    $stmt->bindValue(":id", $_SESSION['user_id']);
                    
                    $stmt->execute();

                    $chars = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    foreach($chars as $char) { ?>
                        <div class="charIcon" id="<?php echo $char['char_id']; ?>" style="border: 5px solid <?php echo $char['color']; ?>">
                            <img src="../src/images/char_images/<?php if($char['user_id'] === 2) {
                                echo 'preset/' . $char['image'];
                            } else {
                                echo 'custom/' . $char['image'];
                            } ?>">
                        </div>
                    <?php } ?>
                </div>

                <div id="chardViewer">
                    <div id="chardContent">
                        <img id="chardNation" src="" alt="">


                        <div id="chardBanner">
                            <h1>Hinata Shoyo</h1>
                        </div>

                        <div id="chardTop">
                            <div>
                                <p>16 YRS</p>
                                <p>90</p>

                                <img src="../src/images/char_images/preset/hinataHS.png" alt="">

                                <p>173cm</p>
                                <p>MIDDLE BLOCKER</p>
                            </div>
                        </div>

                        <div id="chardTeam">
                            <h3>Karasuno</h3>
                        </div>

                        <div id="chardBottom">
                            <div>
                                <p id="power">PWR: 99</p>
                                <p id="speed">SPE: 99</p>
                                <p id="jump">JUM: 99</p>
                                <p id="receive">REC: 99</p>
                                <p id="block">BLO: 99</p>
                                <p id="setting">SET: 99</p>
                                <p id="technique">TEC: 99</p>
                                <p id="game_sense">GAM: 99</p>
                                <p id="serve">SER: 98</p>
                            </div>
                        </div>

                        <div id="chardAuthor">
                            <h4>Furudate</h4>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <?php include '../includes/footer.php'; ?>

    <script type="module">
    import { switchPage } from '../src/scripts/redirectScript.js';
    import { selectChar } from '../src/scripts/select_char.js';

    document.querySelectorAll('.charIcon').forEach(button => {
        button.addEventListener('click', selectChar);
    });
    </script>
</body>
</html>