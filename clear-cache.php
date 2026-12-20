<?php

echo "Clearing Cache...<br>";

$commands = [
    'php artisan config:clear',
    'php artisan route:clear',
    'php artisan view:clear',
    'php artisan cache:clear',
    'php artisan optimize:clear'
];

foreach ($commands as $cmd) {
    echo "Running: $cmd <br>";
    $output = shell_exec($cmd . " 2>&1");
    echo nl2br($output) . "<br><hr>";
}

echo "<br><strong>Done! Try refreshing your website.</strong>";