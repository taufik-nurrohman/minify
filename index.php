<?php

if (is_file(__DIR__ . '/tools/test/x.php')) {
    header('location: tools/test/x.php');
    exit;
}

if (is_file(__DIR__ . '/tools/try/x.php')) {
    header('location: tools/try/x.php');
    exit;
}

header('location: /');