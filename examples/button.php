<?php

require_once __DIR__ . '/../vendor/autoload.php';

use PhpBootstrap5\Button;

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>PHP Bootstrap 5 Library - Button Example</title>
</head>
<body>
    <div class="container">
        <h1>Button Examples</h1>

        <h2>Styles</h2>
        <?php
        echo new Button('Primary', 'primary');
        echo new Button('Secondary', 'secondary');
        echo new Button('Success', 'success');
        echo new Button('Danger', 'danger');
        echo new Button('Warning', 'warning');
        echo new Button('Info', 'info');
        echo new Button('Light', 'light');
        echo new Button('Dark', 'dark');
        echo new Button('Link', 'link');
        ?>

        <h2>Outline Styles</h2>
        <?php
        echo (new Button('Primary', 'primary'))->outline();
        echo (new Button('Secondary', 'secondary'))->outline();
        echo (new Button('Success', 'success'))->outline();
        echo (new Button('Danger', 'danger'))->outline();
        echo (new Button('Warning', 'warning'))->outline();
        echo (new Button('Info', 'info'))->outline();
        echo (new Button('Light', 'light'))->outline();
        echo (new Button('Dark', 'dark'))->outline();
        ?>

        <h2>Sizes</h2>
        <?php
        echo (new Button('Large button', 'primary'))->setSize('lg');
        echo new Button('Regular button', 'secondary');
        echo (new Button('Small button', 'danger'))->setSize('sm');
        ?>
    </div>
</body>
</html>
