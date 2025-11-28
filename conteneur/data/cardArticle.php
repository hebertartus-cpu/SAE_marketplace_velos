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


    <div class="card">
        <ul>
            <li><h1>Lorem Ipsum</h1></li>
            <li><img src="assets/test.png" alt=""></li>
            <li><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed non risus. Suspendisse lectus tortor, dignissim sit amet, adipiscing nec, ultricies sed, dolor. Cras elementum ultrices diam.</p></li>
            <ul class="acheter">
                <li><h1>8000€</h1></li>
                <li>
                    <button>Acheter</button>
                </li>
            </ul>
        </ul>
    </div>


    
    <?php
        $articles = array(new Article(),new Article(),new Article(),new Article());
        foreach ($articles as $article) {
        ?>
            <div class="card">
                <ul>
                    <li><h1><?php $article->nom ?></h1></li>
                    <li><img src="assets/<?php $article->id ?>.png" alt="<?php $article->nom ?>"></li>
                    <li><p><?php $article->description ?></p></li>
                    <ul class="acheter">
                        <li><h1><?php $article->prix ?>€</h1></li>
                        <li>
                            <button>Acheter</button>
                        </li>
                    </ul>
                </ul>
            </div>
        <?php } ?>
</body>
</html>

