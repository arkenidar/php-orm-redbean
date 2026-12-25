<?php

require_once "../../lib/db.php";

$movies = R::find('movie', 'true');

echo "<pre>\n";

foreach ($movies as $imovie) {
    echo '--' . esc($imovie->title) . "\n";
    foreach ($imovie->ownCharacterList as $icharacter) {
        echo esc($icharacter->name) . "\n";
    }
}

echo "</pre>\n";
