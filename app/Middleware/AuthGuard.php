<?php
namespace App\Middleware;

class AuthGuard
{
    public function handle(?string $param = null): void
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
    }
}