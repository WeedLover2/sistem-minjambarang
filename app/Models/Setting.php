<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Setting extends Model
{
    protected string $table = 'settings';

    protected function primaryKey(): string
    {
        return 'setting_id';
    }

    public function __construct()
    {
        parent::__construct();
        $this->ensureTableExists();
    }

    protected function ensureTableExists(): void
    {
        $this->db->exec(
            'CREATE TABLE IF NOT EXISTS settings (
                setting_id INT AUTO_INCREMENT PRIMARY KEY,
                setting_key VARCHAR(100) NOT NULL UNIQUE,
                value VARCHAR(255) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB'
        );

        $cols = $this->db->query('SHOW COLUMNS FROM settings')->fetchAll();
        $hasSettingKey = false;

        foreach ($cols as $col) {
            if (($col['Field'] ?? '') === 'setting_key') {
                $hasSettingKey = true;
                break;
            }
        }

        if (!$hasSettingKey) {
            $this->db->exec('ALTER TABLE settings CHANGE `key` setting_key VARCHAR(100) NOT NULL');
            $this->db->exec('ALTER TABLE settings DROP INDEX `key`');
            $this->db->exec('ALTER TABLE settings ADD UNIQUE KEY setting_key (setting_key)');
        }
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $stmt = $this->db->prepare('SELECT value FROM settings WHERE setting_key = :key LIMIT 1');
        $stmt->execute(['key' => $key]);
        $row = $stmt->fetch();

        return $row ? $row['value'] : $default;
    }

    public function set(string $key, string $value): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO settings (setting_key, value) VALUES (:key, :value)
             ON DUPLICATE KEY UPDATE value = VALUES(value)'
        );

        return $stmt->execute(['key' => $key, 'value' => $value]);
    }
}
