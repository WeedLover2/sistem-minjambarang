<?php
namespace App\Middleware;

class RoleGuard
{
    public function handle(?string $requiredRole = null): void
    {
        if ($requiredRole !== null && ($_SESSION['role'] ?? null) !== $requiredRole) {
            http_response_code(403);
            require __DIR__ . '/../Views/errors/403.php';
            exit;
        }
    }
}