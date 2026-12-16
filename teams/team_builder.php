<?php
require_once __DIR__ . '/../includes/get_session.php';
require_once __DIR__ . '/../includes/db.php';

if(!isset($_SESSION['user_id'])) {
    header('Location: /register_or_login.php');
    exit;
}

$nations = [
    "American", "Belgian", "Brazilian", "British", "Canadian", "Danish", "Dutch", 
    "Finnish", "French", "German", "Iranian", "Irish", "Italian", "Japanese", 
    "Luxembourgish", "Mexican", "Norwegian", "Portuguese", "Polish", "Spanish", "Swedish", "Swiss"
];

$leagues = [
    "Recreational", "Brazil Superliga", "Italy SuperLega", "Turkey Efe League", 
    "Poland PlusLiga", "Russia Super League", "Japan V.League", "RVL", "FVA", "CVL",
    "BVL", "Highschool"

];


if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values = [
        "teamNation", "teamName", "teamColor", "teamLeague",
        "player1", "player2", "player3", "player4", "player5", "player6",
        "player7"];

    $extensions = [
        'image/jpeg' => '.jpg',
        'image/png' => '.png',
        'image/webp' => '.webp'
    ];

    foreach($values as $value) {
        if(!isset($_POST[$value]) || !is_string($_POST[$value])) {
            exit("Missing input field! " . $value);
        }
        $$value = $_POST[$value];
    }

    $teamName = trim($teamName);

    if (!isset($_FILES['teamLogo']) ||
        $_FILES['teamLogo']['error'] !== UPLOAD_ERR_OK) {
        exit("Image upload failed!");
    }

    if(
        is_string($teamName) &&
        filter_var($teamName, FILTER_VALIDATE_REGEXP, [
            "options" => [
                "regexp" => "/^[A-Za-z ]{1,24}$/D"
            ]]) !== false &&
        filter_var($teamColor, FILTER_VALIDATE_REGEXP, [
            "options" => [
                "regexp" => "/^#([A-Fa-f]|[0-9]){6}$/D"
            ]]) !== false &&
        in_array($teamNation, $nations, true) &&
        in_array($teamLeague, $leagues, true)
    ) {

        $charCheck = $pdo->prepare(
            "SELECT *
            FROM characters
            WHERE char_id = :id"
        );
        
        $selectedPlayers = [];

        for($i = 1; $i < 8; $i++) {

            $id = filter_var($_POST["player{$i}"], FILTER_VALIDATE_INT);

            if ($id === false || $id < 1) {
                exit("Player ID isn't valid!");
            }

            if (in_array($id, $selectedPlayers, true)) {
                exit("Duplicate characters aren't allowed!");
            }

            $selectedPlayers[] = $id;

            $charCheck->bindValue(":id", $id, PDO::PARAM_INT);
            $charCheck->execute();
            $char = $charCheck->fetch(PDO::FETCH_ASSOC);
            
            if ($char === false || (
                (int) $char['user_id'] !== (int) $_SESSION['user_id'] &&
                (int) $char['user_id'] !== 2
                )) {
                    exit("Invalid char ID!");
                }
            if($i === 7) {
                if($char['position'] !== 'Libero') {
                    exit("Position 7 must contain the Libero");
                }
            } else {
                if($char['position'] === 'Libero') {
                    exit("Libero must be in position 7.");
                }
            }
        }

        $imageFile = $_FILES['teamLogo'];

        if ($imageFile['size'] > 0 && $imageFile['size'] <= 4000000) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);

            if ($finfo === false) {
                exit("Fileinfo Open failed");
            }

            $mimeType = finfo_file($finfo, $imageFile['tmp_name']);
            $imageDimensions = getimagesize($imageFile['tmp_name']);

            if (isset($extensions[$mimeType])) {
                $teamLogo = bin2hex(random_bytes(16)) . $extensions[$mimeType];
            } else {
                exit("File type not supported.");
            }

            if ($imageDimensions === false ||
                $imageDimensions[0] > 1900 ||
                $imageDimensions[1] > 1900)
                {
                    exit("File's width or height over the limit!");
                }

            $destination = __DIR__ . '/../src/images/team_images/custom/' . $teamLogo;

            if (!move_uploaded_file($imageFile['tmp_name'], $destination)) {
                exit("File failed to move.");
            }
        } else {
            exit("File's size is too much!");
        }

        try {
            $pdo->beginTransaction();

            $teamStmt = $pdo->prepare(
            "INSERT INTO teams
            (team_name, nation, league, color, logo, user_id)
            VALUES
            (:team_name, :nation, :league, :color, :logo, :user_id)"
            );

            $teamStmt->bindValue(':team_name', $teamName);
            $teamStmt->bindValue(':nation', $teamNation);
            $teamStmt->bindValue(':league', $teamLeague);
            $teamStmt->bindValue(':color', $teamColor);
            $teamStmt->bindValue(':logo', $teamLogo);
            $teamStmt->bindValue(':user_id', $_SESSION['user_id']);

            $teamStmt->execute();

            $teamId = $pdo->lastInsertId();

            $teamCharStmt = $pdo->prepare(
                "INSERT INTO team_characters
                (team_id, char_id, captain)
                VALUES
                (:team_id, :char_id, :captain)"
            );

            foreach ($selectedPlayers as $index => $playerId) {
                $teamCharStmt->bindValue(':team_id', $teamId);
                $teamCharStmt->bindValue(':char_id', $playerId);
                $teamCharStmt->bindValue(':captain', $index === 0 ? 1 : 0);
                $teamCharStmt->execute();
            }

            $pdo->commit();

            header("Location: /teams/custom_team.php");
            exit;


        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            unlink($destination);

            error_log($e->getMessage());
            exit("Failed to create team!");
        }

        

    } else {
        exit("Input invalid");
    }

};


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../src/styles/components.css">
    <link rel="stylesheet" href="../src/styles/teambuilder.css">
    <link rel="stylesheet" href="../src/styles/charlists.css">
    <title>Team Builder</title>
</head>
<body>
    <nav>
        <?php include_once '../includes/header.php';
              include_once '../includes/account_button.php';
        ?>
    </nav>
    <main>
        <?php include_once '../includes/side-bars.php'; ?>
        <section id="mainContent">
            <h1>TEAM BUILDER</h1>
            <section id="teamCourt">
                <div id="teamInfo1">
                    <label for="teamNation">Team Nation</label>
                    <select name="teamNation" id="teamNation" form="teamForm" required>
                            <?php 

                            foreach($nations as $nation) {
                                ?><option value="<?= $nation; ?>"><?= $nation; ?></option>
                            <?php } ?>
                        </select>
                    <input type="text" placeholder="Team Name" form="teamForm" id="teamName" name="teamName" pattern="[A-Za-z ]{1,24}" required>
                    <label for="teamColor">Team Color</label>
                    <input type="color" id="teamColor" name="teamColor" form="teamForm" required>
                </div>
                <div id="mainCourt">
                    <div id="spot0" data-checked=false data-position="" class="playerSector">
                        <img class="playerIcon" src="" alt="">
                    </div>
                    <div id="spot1" data-checked=false data-position="" class="playerSector">
                        <img class="playerIcon" src="" alt="">
                    </div>
                    <div id="spot2" data-checked=false data-position="" class="playerSector">
                        <img class="playerIcon" src="" alt="">
                    </div>
                    <div id="spot3" data-checked=false data-position="" class="playerSector">
                        <img class="playerIcon" src="" alt="">
                    </div>
                    <div id="spot4" data-checked=false data-position="" class="playerSector">
                        <img class="playerIcon" src="" alt="">
                    </div>
                    <div id="spot5" data-checked=false data-position="" class="playerSector">
                        <img class="playerIcon" src="" alt="">
                    </div>
                </div>
                <div class="playerSector" id="liberoPosition">
                    <img class="playerIcon" id="liberoIcon" src="" alt="">
                </div>
                <button id="teamSubmit" form="teamForm" type="submit">CREATE TEAM</button>
                <label for="teamLeague">Team League</label>
                <select name="teamLeague" id="teamLeague" form="teamForm">
                    <?php foreach($leagues as $league) { ?>
                        <option value="<?= $league; ?>"><?= $league; ?></option>
                    <?php } ?>
                </select>
                <label for="teamLogo">Team Logo</label>
                <input type="file" name="teamLogo" id="teamLogo" accept="image/*" form="teamForm" required>
            </section>
            <form action="/teams/team_builder.php" method="POST" id="teamForm" enctype="multipart/form-data" hidden>
                <input type="number" name="player1" id="char0" value="" required>
                <input type="number" name="player2" id="char1" value="" required>
                <input type="number" name="player3" id="char2" value="" required>
                <input type="number" name="player4" id="char3" value="" required>
                <input type="number" name="player5" id="char4" value="" required>
                <input type="number" name="player6" id="char5" value="" required>
                <input type="number" name="player7" id="char6" value="" required>
            </form>
            <section id="characterPicker">
                <div id="charList">
                    <?php

                    require_once __DIR__ . '/../includes/db.php';

                    $stmt = $pdo->prepare(
                        "SELECT image,
                        characters.char_id,
                        team_characters.team_id,
                        teams.color,
                        characters.user_id,
                        characters.position
                        FROM characters 
                        LEFT JOIN team_characters
                        ON characters.char_id = team_characters.char_id
                        LEFT JOIN teams
                        ON team_characters.team_id = teams.team_id
                        WHERE characters.user_id IN (2, :id)
                        GROUP BY characters.char_id, characters.image
                        ORDER BY characters.char_id");

                    $stmt->bindValue(":id", $_SESSION['user_id']);
                    $stmt->execute();

                    $chars = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    foreach($chars as $char) { ?>
                        <div class="charIcon" id="<?php echo $char['char_id']; ?>" style="border: 5px solid <?php echo $char['color'] ?? '#555555'; ?>">
                            <img src="../src/images/char_images/<?php $charAuthor = ($char['user_id'] === 2) ? 'preset/' : 'custom/'; echo $charAuthor; echo $char['image']; ?>" alt="">
                        </div>
                    <?php } ?>
                </div>
            </section>
        </section>
    </main>
    <?php include_once '../includes/footer.php'; ?>
</body>

<script type="module" src="../src/scripts/redirectScript.js"></script>
<script src="../src/scripts/teambuilder.js"></script>
</html>