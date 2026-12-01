<?php 
$cartes = json_decode(file_get_contents('data/cartes.json'),true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Red+Hat+Display:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
</head>
<body>
    <section class="header">
        <div class="logo">
            <h1>Abdella<span>h.</span></h1>
        </div>
        <div class="nav">
            <ul>
                <li><a href="#title">Home</a></li>
                <li><a href="#">About</a></li>
                <li><a href="#1">Projects</a></li>
            </ul>
            <hr>
        </section>
        <section class="main">
        </div>
        <div id="title" class="title1">
            <h1>Hello, I'm <br><span>Abdellah.</span></h1><br><br>
            <h5>Passionate web designer and junior <br>frontend developer.<hr></h5>
            <img src="images/windows.jpeg" alt="pc windows"><br>
            <p>I'm a passionate beginner web developer who enjoys creating modern and user-freindly websites.I'm constantly learning new skills and improving my coding abilities to turn creative ideas into reality.</p>
        </div>
        <div class="img">
            <img src="images/icon-html-5.png" alt="html logo">
            <img src="images/icons-css-3.png" alt="css logo">
        </div>
        <div class="btn">
            <button><a href="#">Contact Me &nbsp;&nbsp;↗</a></button>
        </div>
    </section>
    <?php foreach($cartes as $carte): ?>
    <section id="1" class="php">
            <div class="carte1">
           <a href = "#"><img src="<?= $carte['img'] ?>" alt="a craftsman face to the sea"></a>
            <h1><?= $carte['titre'] ?></h1><br>
            <p><?= $carte['contenue'] ?></p>
            </div>
    </section>
    <?php endforeach; ?>
    
    <section class="footer">
        <hr>
        <h1>Abdella<span>h.</span></h1>
        <p>© 2026 Abdellah. All rights reserved.</p>
        <div class="imgs">
            <a href="#"><img src="images/icons-facebook.png" alt="facebook icon"></a>
            <a href="#"><img src="images/icons-whatsapp.png" alt="whatsapp icon"></a>
            <a href="#"><img src="images/icons-instagram.png" alt="instagram icon"></a>
        </div>
    </section>
</body>
</html>