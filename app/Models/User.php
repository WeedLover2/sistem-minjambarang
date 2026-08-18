<?php

namespace App\Models;

class User extends Model
{
    protected string $table = 'users';

    protected function primaryKey(): string
    {
        return 'user_id';
    }

    public function findByUsername(string $username): array|false
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM users WHERE username = :username'
        );
        $stmt->execute(['username' => $username]);
        return $stmt->fetch();
    }

    public function findByRole(string $role): array
    {
        return $this->where('role', $role);
    }

    public function createUser(
        string $username,
        string $plainPassword,
        string $fullName,
        string $role,
        ?string $identityNumber = null
    ): string {
        return $this->create([
            'username'        => $username,
            'password_hash'   => password_hash($plainPassword, PASSWORD_DEFAULT),
            'full_name'       => $fullName,
            'role'            => $role,
            'identity_number' => $identityNumber,
        ]);
    }

    public function updatePassword(int $userId, string $plainPassword): bool
    {
        return $this->update($userId, [
            'password_hash' => password_hash($plainPassword, PASSWORD_DEFAULT),
        ]);
    }

    public function verifyPassword(string $plainPassword, string $hash): bool
    {
        return password_verify($plainPassword, $hash);
    }
}