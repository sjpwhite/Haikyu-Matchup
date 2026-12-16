<?php
require_once __DIR__ . '/../includes/get_session.php';
require_once __DIR__ . '/../includes/db.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: /register_or_login.php");
    exit("Not logged in");
}

$nations = [
    "American", "Belgian", "Brazilian", "British", "Canadian", "Danish", "Dutch", 
    "Finnish", "French", "German", "Iranian", "Irish", "Italian", "Japanese", 
    "Luxembourgish", "Mexican", "Norwegian", "Portuguese", "Polish", "Spanish", "Swedish", "Swiss"
];

$positions = ['Setter', 'Middle Blocker', "Outside Hitter", "Opposite Hitter", "Libero"];

$stats = [
    "power", "speed", "receive", "block", "jump",
    "serve", "setting", "technique", "game_sense", "stamina"
];

if($_SERVER['REQUEST_METHOD'] === 'POST') {

    $values = array_merge([
    "charName", "charGender", "charNation",
    "charAge", "charHeight", "charPosition"
    ], $stats);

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

    $charName = trim($charName);

    if (!isset($_FILES['charImage']) ||
        $_FILES['charImage']['error'] !== UPLOAD_ERR_OK) {
        exit("Image upload failed!");
    }

    if(
        is_string($charName) &&
        filter_var($charName, FILTER_VALIDATE_REGEXP, [
            "options" => [
                "regexp" => "/^[A-Za-z ]{1,24}$/D"
            ]]) !== false &&
        filter_var($charAge, FILTER_VALIDATE_INT, [
            "options" => [
                "min_range" => 16,
                "max_range" => 99
            ]]) !== false &&
        filter_var($charHeight, FILTER_VALIDATE_INT, [
            "options" => [
                "min_range" => 100,
                "max_range" => 240
            ]]) !== false &&
        in_array($charNation, $nations, true) &&
        in_array($charPosition, $positions, true) &&
        in_array($charGender, ['male', 'female', 'other'], true)
    ) {
    foreach($stats as $stat) {
        if (filter_var($$stat, FILTER_VALIDATE_INT, [
                "options" => [
                    "min_range" => 1,
                    "max_range" => 99
        ]]) === false) { 
            die("One of the stat inputs is invalid.");
        }
        $$stat = (int) $$stat;
        }
    $charAge = (int) $charAge;
    $charHeight = (int) $charHeight;

    $imageFile = $_FILES['charImage'];

    if ($imageFile['size'] > 0 && $imageFile['size'] <= 4000000) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);

        if ($finfo === false) {
            exit("Fileinfo Open failed");
        }

        $mimeType = finfo_file($finfo, $imageFile['tmp_name']);
        $imageDimensions = getimagesize($imageFile['tmp_name']);

        if (isset($extensions[$mimeType])) {
            $charImage = bin2hex(random_bytes(16)) . $extensions[$mimeType];
        } else {
            exit("File type not supported.");
        }

        if ($imageDimensions === false ||
            $imageDimensions[0] > 1900 ||
            $imageDimensions[1] > 1900)
            {
                exit("File's width or height over the limit!");
            }

        $destination = __DIR__ . '/../src/images/char_images/custom/' . $charImage;

        if (!move_uploaded_file($imageFile['tmp_name'], $destination)) {
            exit("File failed to move.");
        }
    } else {
        exit("File's size is too much!");
    }


    $charStmt = $pdo->prepare(
        "INSERT INTO characters
        (name, gender, nationality, age, height, position, power, speed, receive, block, jump, serve, setting, technique, game_sense, stamina, image, author_id)
        VALUES (:name, :gender, :nationality, :age, :height, :position, :power, :speed, :receive, :block, :jump, :serve, :setting, :technique, :game_sense, :stamina, :image, :author_id)"
    );

    $charStmt->bindValue(':name', $charName, PDO::PARAM_STR);
    $charStmt->bindValue(':gender', $charGender, PDO::PARAM_STR);
    $charStmt->bindValue(':nationality', $charNation, PDO::PARAM_STR);
    $charStmt->bindValue(':age', $charAge, PDO::PARAM_INT);
    $charStmt->bindValue(':height', $charHeight, PDO::PARAM_INT);
    $charStmt->bindValue(':position', $charPosition, PDO::PARAM_STR);

    foreach($stats as $stat) {
        $charStmt->bindValue(':' . $stat, $$stat, PDO::PARAM_INT);
    }

    $charStmt->bindValue(':image', $charImage);
    $charStmt->bindValue(':author_id', $_SESSION['user_id'], PDO::PARAM_INT);

    $charStmt->execute();

    header("Location: /characters/custom_char.php", true, 303);
    exit;


    } else {
        exit("Input invalid.");
    }
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../src/styles/components.css">
    <link rel="stylesheet" href="../src/styles/charbuilder.css">
    <title>Character Builder</title>
</head>
<body>
    <nav>
            <?php include '../includes/header.php'; 
          include '../includes/account_button.php'; ?>
    </nav>
    <main>
        <?php include '../includes/side-bars.php'; ?>
        <section id="mainContent">
            <h2 id='chartitle'>CHARACTER BUILDER</h2>
            <div id="buildContainer">
                <div id='characterCard'>
                    <div id="cardBanner">
                        <h1>IDENTIFICATION CARD</h1>
                    </div>

                    <form action="/characters/char_builder.php" id="characterForm" method="POST" enctype="multipart/form-data"></form>
                    <input type="text" name="charName" id="charName" placeholder="Input Name.." form="characterForm" pattern="[A-Za-z ]{1,24}" required>
                    <p id="personalLabel">PERSONAL</p>
                    <p id="statsLabel">STATS</p>
                    <div id="cardPhoto">
                        <label for="charImage" id="previewHolder">
                            <img src="../src/images/assets/char_image_placerholder.png" alt="character preview" id="imagePreview">
                        </label>
                        <input type="file" name="charImage" id="charImage" accept="image/*" form="characterForm" hidden required>
                    </div>
                    <p id="hiddenImage" hidden>Image can't be randomized!</p>
                    <div id="personalInputs">
                        <label for="charGender">Gender</label>
                        <div id="genderWars">
                            <input type="radio" name="charGender" id="maleGender" value="male" form="characterForm" required>
                            <label for="maleGender">Male</label>
                            <input type="radio" name="charGender" id="femaleGender" value="female" form="characterForm" required>
                            <label for="femaleGender">Female</label>
                            <input type="radio" name="charGender" id="otherGender" value="other" form="characterForm" required>
                            <label for="otherGender">Other</label>
                        </div>
                        <label for="charNation">Nationality</label>
                        <select name="charNation" id="charNation" form="characterForm" required>
                            <?php 

                            foreach($nations as $nation) {
                                ?><option value="<?= $nation; ?>"><?= $nation; ?></option>
                            <?php } ?>
                        </select>

                        <label for="charAge">Age</label>
                        <input type="number" name='charAge' id='charAge' form="characterForm" pattern="\d{1,2}" min=16 max=99 required>

                        <label for="cm">cm</label>
                        <label for="charHeight">Height</label>
                        <input type="number" name="charHeight" id='charHeight' form="characterForm" pattern="\d{3}" min=100 max=240 required>

                        <label for="charPosition">Position</label>
                        <select name="charPosition" id="charPosition" form="characterForm" required>
                            <?php 
                            foreach($positions as $position) { ?>
                                <option value="<?= $position; ?>"><?= $position; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div id="statsInputs">
                        <?php

                            foreach($stats as $stat) { ?>
                                <label for="<?= $stat; ?>"><?= str_replace('_', ' ', ucfirst($stat)); ?></label>
                                <input type="number" form="characterForm" min=1 max=99 name="<?= $stat; ?>" id="<?= $stat; ?>" required>
                            <?php }?>
                        
                    </div>
                    <img class='arrows' id='leftArrow' src="../src/images/assets/realarrow.png" alt="left arrow" hidden>
                    <button type="submit" id="submit" form="characterForm">SUBMIT</button>
                    <button type="reset" id="reset" form="characterForm" hidden>RESET</button>
                    <button type="button" id="random" hidden>RANDOMIZE</button>
                    <img class='arrows' id='rightArrow' src="../src/images/assets/realarrow.png" alt="left arrow">
                </div>
            </div>
        </section>
    </main>
    <?php  include '../includes/footer.php'; ?>

    <script type="module">
    import { switchPage } from '../src/scripts/redirectScript.js';

    document.querySelectorAll('.choiceContainer').forEach(button => {
        button.addEventListener('click', switchPage);
    });
    </script>
    <script src="../src/scripts/charbuilder.js"></script>
    <script src="../src/scripts/charRandomize.js"></script>
</body>
</html>