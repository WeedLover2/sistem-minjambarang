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
     * Guard available_stock >= :qty mencegah stok minus (race condition dasar).
     */
    public function decreaseStock(int $itemId, int $qty): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE items
             SET available_stock = available_stock - :qty
               WHERE item_id = :id AND available_stock >= :required_qty'
        );
           $stmt->execute(['qty' => $qty, 'id' => $itemId, 'required_qty' => $qty]);

        return $stmt->rowCount() > 0;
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