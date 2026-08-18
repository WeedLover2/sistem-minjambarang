<?php
require_once __DIR__ . '/../vendor/autoload.php';
session_start();

use App\Core\Router;

$router = new Router();
require __DIR__ . '/../routes/web.php'; // route didaftarkan ke $router di sini

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);