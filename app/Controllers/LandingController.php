<?php

namespace App\Controllers;

use App\Core\Controller;

class LandingController extends Controller
{
    public function index(): void
    {
        if (!empty($_SESSION['user_id'])) {
            $role = $_SESSION['role'] ?? null;

            $this->redirect(match ($role) {
                'ADMIN' => '/admin/dashboard',
                'GURU' => '/guru/catalog',
                'MURID' => '/siswa/catalog',
                default => '/login',
            });
        }

        $this->view('landing');
    }
}
