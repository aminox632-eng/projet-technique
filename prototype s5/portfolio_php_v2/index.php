<?php
require_once __DIR__ . '/data.php';
require_once __DIR__ . '/functions.php';

$projects = loadJsonData(__DIR__ . '/projects.json');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio - <?= e($profil['nom']) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav id="accueil">
        <img src="image/im2.jpg" alt="Logo" class="im2">
        <h2 style="color: white;">Mon <span style="color: blue;">Portfolio</span></h2>
        <div style="color: white;">
            <div class="categorie">
                <?php renderNavIcons($nav_icons); ?>
            </div>
            <?php renderNavLinks($nav_links); ?>
        </div>
    </nav>

    <div id="apropos" class="txt" style="color: white;">
        <h5><span style="color: blue;"> ___ À propos</span></h5>
        <h1>
            <?= e($profil['titre']) ?> <span style="color: blue;"><?= e($profil['mot_cle']) ?></span>
        </h1>
        <h5>
            <?= e($profil['bio']) ?>
        </h5>
    </div>

    <img src="image/image.png" alt="Photo de profil" class="img">

    <div class="info" style="color: white;">
        <?php renderInfoCards($infos); ?>
        <a href="<?= e($profil['email']) ?>">✉️ Me contacter</a>
    </div>

    <hr style="color: gray;">

    <div id="competences" class="end" style="color: white;">
        <h4 style="color: blue;">____ Mes Compétences</h4>
        <h1>Technologies & Outils</h1>
        <h6 style="color: gray;">Voici les principales technologies et outils que j'utilise :</h6>
        <div class="end-img">
            <?php renderCompetences($competences_imgs); ?>
        </div>
    </div>
</body>
</html>
