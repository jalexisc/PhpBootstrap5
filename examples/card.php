<?php

require_once __DIR__ . '/../vendor/autoload.php';

use PhpBootstrap5\Card;
use PhpBootstrap5\Button;

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>PHP Bootstrap 5 Library - Card Example</title>
</head>
<body>
    <div class="container">
        <h1>Card Examples</h1>

        <h2>Basic Card</h2>
        <?php
        $card = new Card();
        $card->setBody('This is a basic card.');
        echo $card;
        ?>

        <h2>Card with Header and Footer</h2>
        <?php
        $card = new Card();
        $card->setHeader('Card Header');
        $card->setBody('This card has a header and a footer.');
        $card->setFooter('Card Footer');
        echo $card;
        ?>

        <h2>Card with Image</h2>
        <?php
        $card = new Card(['style' => 'width: 18rem;']);
        $card->setImage('https://via.placeholder.com/286x180', 'Card image');
        $card->setBody('This card has an image.');
        echo $card;
        ?>

        <h2>Card with everything</h2>
        <?php
        $card = new Card(['style' => 'width: 18rem;']);
        $card->setImage('https://via.placeholder.com/286x180', 'Card image');
        $card->setHeader('Card Header');

        $body = new \PhpBootstrap5\Component();
        $body->addClass('card-body');

        $title = new \PhpBootstrap5\Component(['class' => 'card-title']);
        $title->setTag('h5');
        $title->setContent('Card Title');

        $text = new \PhpBootstrap5\Component(['class' => 'card-text']);
        $text->setTag('p');
        $text->setContent('Some quick example text to build on the card title and make up the bulk of the card\'s content.');

        $button = new Button('Go somewhere', 'primary');

        $body->setContent($title . $text . $button);

        $card->setBody($body);
        $card->setFooter('Card Footer');
        echo $card;
        ?>

    </div>
</body>
</html>
