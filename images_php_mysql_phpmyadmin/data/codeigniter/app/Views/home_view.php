<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil</title>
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
                    <?php if ($session->get('nom') == null) :?>
                        <button class="btn-type-1-inscription"><a href="<?php echo base_url('public/Inscription'); ?>">Inscription</a></button>
                        <button class="btn-type-1"><a href="<?php echo base_url('public/Connexion'); ?>">Connexion</a></button>
                    <?php else: ?>
                        <h3><a href="<?= base_url('public/Dashboard') ?>">Bonjour <?=$session->get('prenom')?> </a></h3>
                        <button class="btn-type-1"><a href="<?= base_url('public/Connexion/deconnexion') ?>">Deconnexion</a></button>
                    <?php endif;?>
                </div>
            </div>
    </nav>
    <div class="diplay-card">
        <?php foreach ($products as $product): ?>
            <div class="card">
                <ul>
                    <li><h1><?= $product->nom?></h1></li>
                    <li><div><img src="<?php echo base_url("public/assets/img/test.png")?>" alt="produit"></div></li>
                    <li><p><?=$product->desc?></p></li>
                    <li>
                    <ul class="acheter">
                        <li><h1 class="prix"><?=$product->prix?>€</h1></li>
                        <li><button><a href="<?php echo base_url('public/Product/' . $product->id)?>">🛒</a></button></li>
                    </ul>
                    </li>
                </ul>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>

