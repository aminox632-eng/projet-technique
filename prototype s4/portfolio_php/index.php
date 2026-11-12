<?php include 'data.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>protfoli </title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
        <img src="image/im2.jpg" alt="#" class="im2">
        <h2 style="color: white;">Mon <span style="color: blue;">Portfolio</span></h2>
        <div style="color: white;">
            <div class="categorie">
                <?php foreach ($nav_icons as $icon): ?>
                    <img src="<?= $icon['src'] ?>" alt="<?= $icon['alt'] ?>">
                <?php endforeach; ?>
            </div>
            
            <?php foreach ($nav_links as $link): ?>
                <h5><a href="<?= $link['href'] ?>"><?= $link['text'] ?></a></h5>
            <?php endforeach; ?>
        
        </div>
    </nav>
    <div class="txt" style="color: white;">
<h5><span style="color: blue;"> ___ Propos</span></h5>
<h1>
    je suis un dévellopeur web <span style="color: blue;">passionné</span>
</h1>
<h5>
    je m'appelle [Votre Nom] et je suis passionné par le développement web. j'aime créer des sites applications modernes, utiles et agréables à utiliser. Mon obectif est de continuer à apprendre, à progresser et de contriuer à des projets qui ont un impact réel.

</h5>
    </div>
    <img src="image/image.png" alt="" class="img">
    <div class="info" style="color: white;">
        <?php foreach ($infos as $info): ?>
            <h5><?= $info['titre'] ?></h5>
            <h6 style="color: blue;"><?= $info['sous_titre'] ?></h6>
        <?php endforeach; ?>
        <a href="#"> ✉️ Me contacter</a>
    </div>
    <hr style="color: gray;">
    <div class="end" style="color: white;">
     <h4 style="color: blue;">____ Mes Compétences</h4>  
     <h1>technologies & Outils</h1>
     <h6 style="color: gray;">Voici les principales technologies et outils que j'utilise :</h6>
     <div class="end-img">
        <?php foreach ($competences_imgs as $img): ?>
            <?php if ($img['special'] === true): ?>
                <img src="<?= $img['src'] ?>" alt="<?= $img['alt'] ?>" class="im10">
            <?php else: ?>
                <img src="<?= $img['src'] ?>" alt="<?= $img['alt'] ?>">
            <?php endif; ?>
        <?php endforeach; ?>
     </div>
     
    </div>
    
</body>
</html>
