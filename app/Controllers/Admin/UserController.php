<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\User;

class UserController extends Controller
{
    protected User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function index(): void
    {
        $this->view('admin/users', [
            'users' => $this->userModel->all('full_name'),
        ]);
    }

    public function create(): void
    {
        $this->view('admin/user-create');
    }

    public function edit(): void
    {
        $user = $this->userModel->find((int) $this->input('user_id'));

        if (!$user) {
            http_response_code(404);
            require __DIR__ . '/../../Views/errors/404.php';
            return;
        }

        $this->view('admin/user-edit', ['user' => $user]);
    }

    public function store(): void
    {
        $this->userModel->createUser(
            $this->input('username'),
            $this->input('password'),
            $this->input('full_name'),
            $this->input('role'),
            $this->input('identity_number')
        );

        $this->redirect('/admin/users');
    }

    public function update(): void
    {
        $id = (int) $this->input('user_id');
        $updateData = [
            'full_name'       => $this->input('full_name'),
            'role'            => $this->input('role'),
            'identity_number' => $this->input('identity_number'),
        ];
        
        // Jika password baru diberikan, hash dan tambahkan ke update
        $newPassword = trim((string) $this->input('password', ''));
        if ($newPassword !== '') {
            $updateData['password_hash'] = password_hash($newPassword, PASSWORD_DEFAULT);
        }

        $this->userModel->update($id, $updateData);
        $this->redirect('/admin/users');
    }

    public function destroy(): void
    {
        $id = (int) $this->input('user_id');
        $this->userModel->delete($id);
        $this->redirect('/admin/users');
    }
}