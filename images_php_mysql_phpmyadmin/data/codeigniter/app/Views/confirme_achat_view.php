<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="<?php echo base_url('public/assets/css/style.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('public/assets/css/couleurs.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('public/assets/css/confirmAchat.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('public/assets/css/cardArticle.css'); ?>">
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
        <form id="search-form" action="<?php echo base_url('public/Home/recherche'); ?>" method="post">
            <input class="searchbar" type="search" name="keyword" placeholder="Rechercher" >
        </form>
        <div class="bouttons">
            <h3><a href="<?= base_url('public/Dashboard') ?>">Bonjour <?=session()->get('prenom')?> </a></h3>
            <button class="btn-type-1"><a href="<?= base_url('public/Connexion/deconnexion') ?>">Deconnexion</a></button>
        </div>
    </div>
</nav>
<div id="content">
    <div class="card">
        <ul>
            <li><h1><?= $product->nom?></h1></li>
            <li><div><img src="<?php echo base_url("public/assets/imageProduit/$product->id.jpg")?>" alt="produit"></div></li>
            <li><p><?=$product->desc?></p></li>
            <li>
                <ul class="acheter">
                    <li><h1 class="prix">Sous-total: <?=number_format($product->prix * $quantite, 2)?>€</h1></li>
                    <li><h2 class="prix">Frais de livraison: <span id="fraisLivraison"><?= isset($fraisLivraison) ? number_format($fraisLivraison, 2) : '0.00' ?>€</span></h2></li>
                    <li><h1 class="prix">Total: <span id="totalAchat"><?= isset($total) ? number_format($total, 2) : number_format($product->prix * $quantite, 2) ?>€</span></h1></li>
                    <li><h1 class="prix">quantite : <?=$quantite?></h1></li>
                </ul>
            </li>
        </ul>
    </div>
    <div id="achat-produit">
        <h2>Confirmation de l'achat</h2>
        <form action="<?= base_url('public/Product/achatConfirme')?>" method="post">
            <label for="mode_livraison">Mode de livraison</label>
            <select name="mode_livraison" id="mode_livraison">
                <?php $selected = $modeLivraison ?? 'standard'; ?>
                <option value="standard" data-fee="<?= isset($livraisonModes['standard']) ? $livraisonModes['standard'] : 0 ?>" <?= $selected === 'standard' ? 'selected' : '' ?>>Standard</option>
                <option value="express" data-fee="<?= isset($livraisonModes['express']) ? $livraisonModes['express'] : 0 ?>" <?= $selected === 'express' ? 'selected' : '' ?>>Express</option>
                <option value="point_relais" data-fee="<?= isset($livraisonModes['point_relais']) ? $livraisonModes['point_relais'] : 0 ?>" <?= $selected === 'point_relais' ? 'selected' : '' ?>>Point relais</option>
            </select>
            <div style="margin-top:1rem">
                <label><input type="checkbox" name="gardeboue" id="gardeboue" data-fee="10"> Garde-boue (+10€)</label>
                <br>
                <label><input type="checkbox" name="assurance" id="assurance" data-fee="50"> Assurance (+50€)</label>
                <br>
                <label><input type="checkbox" name="livraison_montee" id="livraison_montee" data-fee="30"> Livraison montée (+30€)</label>
            </div>
            <input id="button" type="submit" value="Confirmer l'achat">
        </form>
    </div>
</div>

<script>
    (function() {
        var select = document.getElementById('mode_livraison');
        if (!select) return;
        var fraisSpan = document.getElementById('fraisLivraison');
        var totalSpan = document.getElementById('totalAchat');
        var basePrix = <?= json_encode((float)($product->prix)) ?>;
        var quantite = <?= json_encode((int)$quantite) ?>;
        var sousTotalSpan = document.querySelector('.acheter .prix');
        var sousTotal = basePrix * quantite;
        var optionCheckboxes = [
            document.getElementById('gardeboue'),
            document.getElementById('assurance'),
            document.getElementById('livraison_montee')
        ].filter(Boolean);

        function updateTotals() {
            var fee = parseFloat(select.options[select.selectedIndex].getAttribute('data-fee') || '0');
            var optionsFee = 0;
            for (var i = 0; i < optionCheckboxes.length; i++) {
                if (optionCheckboxes[i].checked) {
                    optionsFee += parseFloat(optionCheckboxes[i].getAttribute('data-fee') || '0');
                }
            }
            var prixUnitaire = basePrix + optionsFee;
            sousTotal = prixUnitaire * quantite;
            if (sousTotalSpan) sousTotalSpan.textContent = 'Sous-total: ' + sousTotal.toFixed(2) + '€';
            if (fraisSpan) fraisSpan.textContent = fee.toFixed(2) + '€';
            if (totalSpan) totalSpan.textContent = (sousTotal + fee).toFixed(2) + '€';
        }
        select.addEventListener('change', updateTotals);
        for (var i = 0; i < optionCheckboxes.length; i++) {
            optionCheckboxes[i].addEventListener('change', updateTotals);
        }
        updateTotals();
    })();
</script>
