<?php
require_once __DIR__ . '/vendor/autoload.php';
// ensure session path is writable in sandboxed environments
ini_set('session.save_path', sys_get_temp_dir());
session_start();

use App\Core\Router;

$router = new Router();
require __DIR__ . '/routes/web.php';

// Simulate a GET request to /login
ob_start();
$router->dispatch('GET', '/login');
$content = ob_get_clean();

// Dump result with surrounding markers to make output clear
echo "---BEGIN-OUTPUT---\n";
echo $content;
echo "\n---END-OUTPUT---\n";
