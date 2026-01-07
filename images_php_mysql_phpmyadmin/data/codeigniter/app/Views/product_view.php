<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="<?php echo base_url('public/assets/css/product.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('public/assets/css/style.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('public/assets/css/couleurs.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('public/assets/css/cardArticle.css'); ?>">
   </head>
<body>
    <nav class="navbar">
            <div class="box1_header">
                <a href="<?php echo base_url('public')?>">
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
                <form id="search-form" action="<?php echo base_url('public/Home/recherche'); ?>" method="post">
                    <input class="searchbar" type="search" name="keyword" placeholder="Rechercher" >
                </form>
                <div class="bouttons">
                    <?php if (session()->get('nom') == null) :?>
                        <button class="btn-type-1-inscription"><a href="<?php echo base_url('public/Inscription'); ?>">Inscription</a></button>
                        <button class="btn-type-1"><a href="<?php echo base_url('public/Connexion'); ?>">Connexion</a></button>
                    <?php else: ?>
                        <h3><a href="<?= base_url('public/Dashboard') ?>">Bonjour <?=session()->get('prenom')?> </a></h3>
                        <button class="btn-type-1"><a href="<?= base_url('public/Connexion/deconnexion') ?>">Deconnexion</a></button>
                    <?php endif;?>
                </div>
            </div>
    </nav>

    <div id="div_produit">
        <div id="subdiv-1">
            <div id="presentation">
                <h1><?=$product->nom?></h1>
                <img src="<?php echo base_url("public/assets/imageProduit/$product->id.jpg")?>"><!-- la faut mettre le carousel -->
            </div>
            <form id="infos" action="<?php echo base_url("public/Product/acheter")?>" method="post">
                <h2><?=$product->prix?>€</h2>
                <p>Vendu et expédié par : <span id="vendeur">Lorem</span></p>
                <p>Liraison gratuite le <span id="date-liv">quintidi 10 Nivose</span></p>
                <p id="stock-text">En Stock</p>
                <select name="quantite" id="quantity-select">
                    <?php for ($i = 1; $i <= $product->stock; $i++): ?>
                        <option value="<?=$i?>"><?=$i?></option>
                    <?php endfor; ?>
                </select>
                <input type="submit" value="Acheter" id="btn-acheter">
            </form>
        </div>
        <div id="description">
            <h2>Description</h2>
            <p><?=$product->desc?></p>
        </div>
    </div>
    <div class="diplay-card">
        <?php foreach ($data as $element): ?>
            <?php if ($product != $element): ?>
                <div class="card">
                    <ul>
                        <li><h1><?= $element->nom?></h1></li>
                        <li><div><img src="<?php echo base_url("public/assets/imageProduit/$product->id.jpg")?>" alt="produit"></div></li>
                        <li><p><?=$element->desc?></p></li>
                        <li>
                        <ul class="acheter">
                            <li><h1 class="prix"><?=$element->prix?>€</h1></li>
                            <li><button><a href="<?php echo base_url("public/Product/" . $element->id)?>">🛒</a></button></li>
                        </ul>
                        </li>
                    </ul>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</body>
</html>