<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="<?php echo base_url('public/assets/css/style.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('public/assets/css/couleurs.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('public/assets/css/cardArticle.css');?>">
</head>
<body>
<nav class="navbar">
    <div class="box1_header">
        <a href="<?php echo base_url('public'); ?>">
            <img class="logo" src="<?php echo base_url('public/assets/img/logo.jpg');?>">
        </a>
        <div class="display-categories">
            <button class="categories">Catégories v</button>
            <ul>
                <li><a>test1</a></li>
                <li><a>test2</a></li>
                <li><a>test3</a></li>
                <li><a>test4</a></li>
                <li><a>test5</a></li>
                <li><a>test6</a></li>
                <li><a>test7</a></li>
                <li class="last-li"><a>test8</a></li>
            </ul>
        </div>
        <input class="searchbar" type="search" placeholder="Rechercher" >

        <div class="bouttons">
            <h3>Bonjour <?=session()->get('prenom')?> </h3>
        </div>
    </div>
</nav>
<div id="commandes">
    <?php foreach($produits as $produit): ?>
        <p>produit : <?= $produit['produit']->nom?></p>
        <p>vendeur : <?= $produit['vendeur']->nom?></p>
    <?php endforeach; ?>
</div>

<div id="infos">
    <p><?= $user->nom?></p>
    <p><?= $user->prenom ?></p>
</div>
</body>
</html>
