<?php

namespace App\Models;

class Jurusan extends Model
{
    protected string $table = 'jurusan';

    protected function primaryKey(): string
    {
        return 'jurusan_id';
    }

    public function findByName(string $name): array|false
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM jurusan WHERE name = :name'
        );
        $stmt->execute(['name' => $name]);
        return $stmt->fetch();
    }
}
