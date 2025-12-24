<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo base_url('public/assets/css/connexion.css'); ?>">
    
    <title>Document</title>
</head>
<body>

    <div class="connexion-card">
        <a href="<?php echo base_url('public'); ?>"><img src="<?php echo base_url('public/assets/img/logo.jpg'); ?>" class="logo"></a>
        <h1 class="title">Connexion</h1>
        <div>
            <p class="str-type1">Identifiant :</p>
            <input type="text" placeholder="Identifiant" class="info-btn">
        </div>
        <div>
            <p class="str-type2">Mot de passe :</p>
            <input type="text" placeholder="Mot de passe" class="info-btn">
        </div>
        <p class="piti-txt1">Pas encore de compte ? : <a href="<?php echo base_url('public/Inscription'); ?>" class="click-here">Inscription</a></p>
        <p class="piti-txt2">Mot de passe oublié ? : <a href="<?php echo site_url('public/Connexion'); ?>" class="click-here">Cliquez ici</a></p>
        <button class="seconnecter">Se Connecter</button>
    </div>
</body>
</html>