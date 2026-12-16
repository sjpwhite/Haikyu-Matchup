<?php
require_once __DIR__ . '/../includes/get_session.php';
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
        </section>
    </main>
    <?php // include_once '../includes/footer.php'; ?>
</body>

<script type="module" src="../src/scripts/redirectScript.js"></script>

</html>