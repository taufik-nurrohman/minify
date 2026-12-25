<?php

foreach (['css', 'html', 'js', 'json', 'php', 'svg', 'xml'] as $x) {
    if (!function_exists("x\\minify\\x\\" . $x)) {
        require __DIR__ . DIRECTORY_SEPARATOR . 'x' . DIRECTORY_SEPARATOR . $x . '.php';
    }
}