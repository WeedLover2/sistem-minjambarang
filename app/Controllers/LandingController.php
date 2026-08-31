<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

/**
 * LandingController
 *
 * Menangani halaman landing publik (guest). Jika user sudah memiliki
 * session aktif, request dialihkan langsung ke dashboard sesuai role
 * agar tidak melihat halaman landing lagi.
 */
class LandingController extends Controller
{
    /**
     * Mapping role -> tujuan redirect setelah login.
     * Sesuaikan path ini dengan route yang terdaftar di routes/web.php.
     */
    private const DASHBOARD_ROUTES = [
        'ADMIN' => '/admin/dashboard',
        'GURU'  => '/guru/catalog',
        'MURID' => '/siswa/catalog',
    ];

    public function index(): void
    {
        if ($this->isLoggedIn()) {
            $this->redirectToDashboard();
            return;
        }

        $this->render('landing', [
            'pageTitle' => 'Beranda',
        ]);
    }

    /**
     * Cek session user_id. Asumsi: AuthController menyimpan
     * $_SESSION['user_id'] dan $_SESSION['role'] saat login berhasil.
     */
    private function isLoggedIn(): bool
    {
        return !empty($_SESSION['user_id']);
    }

    private function redirectToDashboard(): void
    {
        $role = strtoupper((string) ($_SESSION['role'] ?? ''));
        $destination = self::DASHBOARD_ROUTES[$role] ?? '/dashboard';

        header('Location: ' . $destination);
        exit;
    }

    /**
     * Render view. Memakai helper view() dari Core\Controller jika sudah
     * tersedia di base class Anda; kalau belum ada, fallback ke require
     * langsung supaya controller ini tetap jalan tanpa perlu diubah lagi
     * begitu Core\Controller diisi helper-nya.
     *
     * @param array<string, mixed> $data
     */
    private function render(string $view, array $data = []): void
    {
        if (method_exists($this, 'view')) {
            $this->view($view, $data);
            return;
        }

        extract($data, EXTR_SKIP);
        $viewPath = dirname(__DIR__) . '/Views/' . $view . '.php';

        if (!is_file($viewPath)) {
            http_response_code(500);
            echo "View tidak ditemukan: {$view}";
            return;
        }

        require $viewPath;
    }
}