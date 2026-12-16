<?php
require_once __DIR__ . '/includes/get_session.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="src/styles/components.css">
    <link rel="stylesheet" href="src/styles/about.css">
    <title>About</title>
</head>
<body>
    <nav>
            <?php include 'includes/header.php'; 
          include 'includes/account_button.php'; ?>
    </nav>
    <main>
        <?php include_once 'includes/side-bars.php'; ?>
        <section id="mainContent">
            <h1 id="pageTitle">ABOUT ME</h1>
            <img id="literallyMe" src="/src/images/char_images/custom/stephenjpwhite.png" alt="picture of stephen white">
            <figcaption>Stephen J.P. White - Creator of MatchUp!!</figcaption>

            <div id="textSection">
                <p>This will be only be a short description of myself and my plans, 
                    but I appreciate you taking the time to read over this, regardless.</p>

                <p>As you could've guessed this website was made by me.
                    I prominently used PHP & JavaScript for the functionality, with the addition of SQL. 
                    This was a project I decided to pursue, not only to learn more about web development, 
                    but to display to future interests what I can do.</p>

                <p>Speaking of, for 2027 & 2028 I'll be searching for a place to further my understanding of technology as an intern. 
                    If I've piqued your interest with my website and you've got an internship spot available feel free to send me a 
                    message on <a href="https://www.linkedin.com/in/sjpwhite/">LinkedIn</a>,
                     or just call me on my <a href="tel:31683070332">personal phone.</a></p>

                <p>If you're simply interested in more work of mine you could check out my <a href="https://github.com/sjpwhite/">GitHub</a>,
                 or on my own website: <a href="https://sjpwhite.com">sjpwhite.com</a></p>
                <p>That's all for now. Have fun exploring the rest of the site!</p>
            </div>
        </section>
    </main>
    <?php include_once 'includes/footer.php'; ?>
</body>

<script type="module" src="src/scripts/redirectScript.js"></script>

</html>