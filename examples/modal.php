<?php

require_once __DIR__ . '/../vendor/autoload.php';

use PhpBootstrap5\Modal;
use PhpBootstrap5\Button;

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <title>PHP Bootstrap 5 Library - Modal Example</title>
</head>
<body>
    <div class="container">
        <h1>Modal Example</h1>

        <?php
        $modal = new Modal('exampleModal', 'Launch demo modal');
        $modal->setHeader('Modal title');
        $modal->setBody('Woohoo, you\'re reading this text in a modal!');

        $closeButton = new Button('Close', 'secondary');
        $closeButton->setAttribute('data-bs-dismiss', 'modal');
        $saveButton = new Button('Save changes', 'primary');
        $modal->setFooter($closeButton . $saveButton);

        echo $modal->renderTrigger();
        echo $modal->render();
        ?>

    </div>
</body>
</html>
