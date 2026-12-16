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
    <title>Character Info</title>
</head>
<body>
    <nav>
            <?php include '../includes/header.php'; 
          include '../includes/account_button.php'; ?>
    </nav>
    <main>
        <?php include_once '../includes/side-bars.php'; ?>
        <section id="mainContent">
            <h1 id="pageTitle">CHARACTER INFO</h1>
            <div id="infoSection">
                <div id="viewerSection">
                    <h2>CHARACTERS</h2>
                    <img src="../src/images/assets/charviewer_example.png" alt="">
                    <div id="viewerText">
                        <div></div>
                        <p>In character viewer pages (Preset, Custom and OR), you'll see two things: a character picker & an overview of character info</p>
                        <p style="width: 40%;">CHARACTER PICKER</p>
                        <p>Pick any character you want! You'll be able to read their stats in the info overview on the right.</p>
                        <p style="width: 37%;">CHARACTER INFO</p>
                        <p>Here you'll be able to see the info of the character you picked. Their name, personal info, stats & author!</p>
                        <p style="background-color: unset;"></p>
                        <p></p>
                    </div>
                </div>
                <div id="builderSection">
                    <h2>CHARACTER BUILDER</h2>
                    <img src="../src/images/assets/charbuilder_example.png" alt="">
                    <div id="builderText">
                        <div></div>
                        <p>The character builder page is represented by an ID. To create a character you need to fill in the necessary stats in this ID, and then submit!
                            
                        </p>
                        <p>GENERAL</p>
                        <p>You can input their name, image, age, etc. in the slots on to the left of stats.</p>
                        <p style="width: 20%;">STATS</p>
                        <p>This is where you decide how much of a beast your character will be!</p>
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