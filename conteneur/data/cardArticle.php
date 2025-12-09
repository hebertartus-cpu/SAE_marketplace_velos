<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cardArticle</title>
    <link rel="stylesheet" href="css/cardArticle.css">
    <link rel="stylesheet" href="css/couleurs.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div style="display: flex;">
<?php
    $articles = array(new Article(1, 65210, 6, "premier"),new Article(2, 8412, 8, "deuxieme"),new Article(3, 98794, 645, "troisieme"),new Article(4, 98465132, 5, "quatrieme"));
    foreach ($articles as $article) {
    ?>
        <div class="card">
            <ul>
                <li><h1><?php echo $article->name ?></h1></li>
                <li><div><img src="assets/<?php echo $article->id ?>.png" alt="<?php echo $article->name ?>"></div></li>
                <li><p><?php echo $article->description ?></p></li>
                <ul class="acheter">
                    <li><h1><?php echo $article->prix/100 ?>€</h1></li>
                    <li>
                        <button>Acheter</button>
                    </li>
                </ul>
            </ul>
        </div>
    <?php } ?>
    </div>
</body>
</html>

