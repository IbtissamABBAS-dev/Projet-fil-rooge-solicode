 <?php
 $data = require 'data.php';
 ?>
 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page d'accueil SkinMatch</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <a href="index.html" class="logo">Skin<span>Match</span></a>
        <nav class="navbar">
            <a href="#">Accueil</a>
            <a href="#">Skin Photo</a>
             <a href="#">Routine</a>
              <a href="#">Produits</a>
               <a href="#">Coupons</a>
               <a href="#">Community</a>
        </nav>

    </header>
    <section class="hero">
        <h1>Your Skin,your <span class="accent">Match</span></h1>
        <p class="text"> Prenez une photo, découvrez votre type de peau et recevez 
    une routine adaptée à votre budget.</p>
    <a href="#" class="btn">Lancer Skin Photo</a>
    </section>
     <div class="container">
        <h2>Comment ça marche ?</h2>
     </div>
    <section class="work">
        <?php foreach ($data as $step):?>
        <div class="carte">
            <h3><?=$step['action']?></h3>
            <p><?=$step['edea']?></p>
        </div>
        <?php endforeach;?>
        

    </section>
    <section class="proudact">
    <h3>Nos produits</h3>

    <div class="work">

        <div class="carte">
            <h3>Glycolic Acid 7%</h3>
            <p>Sérum pour un teint lumineux.</p>
            <strong>180 DH</strong>
        </div>

        <div class="carte">
            <h3>Hydra Cream</h3>
            <p>Crème pour peaux sèches.</p>
            <strong>220 DH</strong>
        </div>

        <div class="carte">
            <h3>Sun Shield SPF 50</h3>
            <p>Protection solaire légère.</p>
            <strong>150 DH</strong>
        </div>

    </div>
</section>
    <footer>
        <p>© 2026 SkinMatch</p>
    </footer>
</body>
</html>