<?php

(static function () {
    foreach (['css', 'html', 'js', 'json', 'php', 'svg', 'xml'] as $x) {
        require_once __DIR__ . '/x/' . $x . '.php';
    }
})();