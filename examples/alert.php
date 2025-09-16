<?php

require_once __DIR__ . '/../vendor/autoload.php';

use PhpBootstrap5\Alert;

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <title>PHP Bootstrap 5 Library - Alert Example</title>
</head>
<body>
    <div class="container">
        <h1>Alert Examples</h1>

        <h2>Styles</h2>
        <?php
        echo new Alert('A simple primary alert—check it out!', 'primary');
        echo new Alert('A simple secondary alert—check it out!', 'secondary');
        echo new Alert('A simple success alert—check it out!', 'success');
        echo new Alert('A simple danger alert—check it out!', 'danger');
        echo new Alert('A simple warning alert—check it out!', 'warning');
        echo new Alert('A simple info alert—check it out!', 'info');
        echo new Alert('A simple light alert—check it out!', 'light');
        echo new Alert('A simple dark alert—check it out!', 'dark');
        ?>

        <h2>Dismissible</h2>
        <?php
        echo new Alert('<strong>Holy guacamole!</strong> You should check in on some of those fields below.', 'warning', true);
        ?>
    </div>
</body>
</html>
