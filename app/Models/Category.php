<?php

namespace App\Models;

class Category extends Model
{
    protected string $table = 'categories';

    protected function primaryKey(): string
    {
        return 'category_id';
    }

    public function findByName(string $name): array|false
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM categories WHERE name = :name'
        );
        $stmt->execute(['name' => $name]);
        return $stmt->fetch();
    }
}