<?php

namespace App\Models;

use App\Core\Database;
use PDO;

abstract class Model
{
    protected PDO $db;
    protected string $table;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Nama kolom primary key tiap tabel (wajib di-override child class)
     */
    abstract protected function primaryKey(): string;

    public function find(int $id): array|false
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table} WHERE {$this->primaryKey()} = :id"
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function all(?string $orderBy = null): array
    {
        $sql = "SELECT * FROM {$this->table}";
        if ($orderBy) {
            $sql .= " ORDER BY {$orderBy}";
        }
        return $this->db->query($sql)->fetchAll();
    }

    public function create(array $data): string
    {
        $columns      = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));

        $stmt = $this->db->prepare(
            "INSERT INTO {$this->table} ($columns) VALUES ($placeholders)"
        );
        $stmt->execute($data);

        return $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $set = implode(', ', array_map(
            fn ($col) => "$col = :$col",
            array_keys($data)
        ));

        $data['__id'] = $id;

        $stmt = $this->db->prepare(
            "UPDATE {$this->table} SET $set WHERE {$this->primaryKey()} = :__id"
        );

        return $stmt->execute($data);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare(
            "DELETE FROM {$this->table} WHERE {$this->primaryKey()} = :id"
        );
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Helper query WHERE satu kolom, dipakai child model
     * (mis. Item::findByCategory, ItemProposal::findByUser)
     */
    protected function where(string $column, mixed $value): array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table} WHERE {$column} = :value"
        );
        $stmt->execute(['value' => $value]);
        return $stmt->fetchAll();
    }
}