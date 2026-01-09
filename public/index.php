<?php

use CustomBlockParser\Controllers\FileNotFoundController;
use CustomBlockParser\Controllers\HomeController;

require __DIR__ . '/../vendor/autoload.php';

define('CB_PATH', dirname(__DIR__));

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$controller = match ($uri) {
    '/' => new HomeController,
    default => new FileNotFoundController,
};

$response = call_user_func([$controller, 'index']);

$response->send();