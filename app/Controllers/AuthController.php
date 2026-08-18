<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

class AuthController extends Controller
{
    protected User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function showLogin(): void
    {
        $this->view('auth/login');
    }

    public function login(): void
    {
        $username = $this->input('username');
        $password = $this->input('password');

        $user = $this->userModel->findByUsername($username);

        if (!$user || !$this->userModel->verifyPassword($password, $user['password_hash'])) {
            $this->view('auth/login', ['error' => 'Username atau password salah']);
            return;
        }

        $_SESSION['user_id']   = $user['user_id'];
        $_SESSION['role']      = $user['role'];
        $_SESSION['full_name'] = $user['full_name'];

        $this->redirect(match ($user['role']) {
            'ADMIN' => '/admin/dashboard',
            'GURU'  => '/guru/catalog',
            'MURID' => '/siswa/catalog',
        });
    }

    public function logout(): void
    {
        session_destroy();
        $this->redirect('/login');
    }
}