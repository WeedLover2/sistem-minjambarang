<?php

namespace App\Models;

class Item extends Model
{
    protected string $table = 'items';

    protected function primaryKey(): string
    {
        return 'item_id';
    }

    public function findByCategory(int $categoryId): array
    {
        return $this->where('category_id', $categoryId);
    }

    /**
     * Hitung berapa banyak items di kategori tertentu
     */
    public function countByCategory(int $categoryId): int
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) as count FROM items WHERE category_id = :category_id'
        );
        $stmt->execute(['category_id' => $categoryId]);
        $result = $stmt->fetch();
        return (int) ($result['count'] ?? 0);
    }

    /**
     * Hitung berapa banyak items di jurusan tertentu
     */
    public function countByJurusan(int $jurusanId): int
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) as count FROM items WHERE jurusan_id = :jurusan_id'
        );
        $stmt->execute(['jurusan_id' => $jurusanId]);
        $result = $stmt->fetch();
        return (int) ($result['count'] ?? 0);
    }

    /**
     * Katalog barang lengkap dengan nama kategori (untuk halaman katalog Guru/Siswa)
     */
    public function allWithCategory(?string $jurusanName = null): array
    {
        $sql = "SELECT i.*, c.name AS category_name, j.name AS jurusan_name, i.location AS item_location
                FROM items i
                LEFT JOIN categories c ON c.category_id = i.category_id
                LEFT JOIN jurusan j ON j.jurusan_id = i.jurusan_id";

        $params = [];
        $jurusanName = trim((string) ($jurusanName ?? ''));

        if ($jurusanName !== '') {
            $sql .= ' WHERE j.name = :jurusanName';
            $params['jurusanName'] = $jurusanName;
        }

        $sql .= ' ORDER BY i.name';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function totalStock(): int
    {
        return (int) $this->db->query('SELECT COALESCE(SUM(total_stock), 0) FROM items')->fetchColumn();
    }

    public function searchByName(string $keyword): array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM items WHERE name LIKE :keyword ORDER BY name'
        );
        $stmt->execute(['keyword' => "%{$keyword}%"]);
        return $stmt->fetchAll();
    }

    /**
     * Kurangi stok tersedia saat peminjaman disetujui.
     * 
     * ATOMICITY FIX (2026-08-31):
     * Menggunakan transaction + row-level locking (SELECT...FOR UPDATE) untuk
     * mencegah race condition. Dua approval concurrent tidak bisa lagi sama-sama
     * decrement stock jika stock tidak cukup.
     */
    public function decreaseStock(int $itemId, int $qty): bool
    {
        try {
            $this->db->beginTransaction();

            // Kunci baris item untuk mencegah concurrent updates
            $stmt = $this->db->prepare(
                'SELECT available_stock FROM items WHERE item_id = :id FOR UPDATE'
            );
            $stmt->execute(['id' => $itemId]);
            $row = $stmt->fetch();

            // Jika stok tidak cukup, rollback dan return false
            if (!$row || (int) $row['available_stock'] < $qty) {
                $this->db->rollBack();
                return false;
            }

            // Stok cukup: lakukan pengurangan
            $stmt = $this->db->prepare(
                'UPDATE items SET available_stock = available_stock - :qty WHERE item_id = :id'
            );
            $result = $stmt->execute(['qty' => $qty, 'id' => $itemId]);

            $this->db->commit();
            return $result;
        } catch (\Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Kembalikan stok saat barang dikembalikan / peminjaman ditolak
     */
    public function increaseStock(int $itemId, int $qty): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE items
             SET available_stock = available_stock + :qty
             WHERE item_id = :id'
        );
        return $stmt->execute(['qty' => $qty, 'id' => $itemId]);
    }
}