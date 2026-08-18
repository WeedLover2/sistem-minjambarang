<?php

namespace App\Models;

class Borrowing extends Model
{
    protected string $table = 'borrowings';

    protected function primaryKey(): string
    {
        return 'borrowing_id';
    }

    /**
     * Riwayat peminjaman milik satu user login (Guru/Siswa "my-approvals")
     */
    public function findByUser(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT b.*, i.name AS item_name
             FROM borrowings b
             JOIN items i ON i.item_id = b.item_id
             WHERE b.user_id = :user_id
             ORDER BY b.request_date DESC'
        );
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }

    /**
     * Antrian persetujuan untuk Admin
     */
    public function findPendingApprovals(): array
    {
        $stmt = $this->db->prepare(
            "SELECT b.*, u.full_name, i.name AS item_name
             FROM borrowings b
             JOIN users u ON u.user_id = b.user_id
             JOIN items i ON i.item_id = b.item_id
             WHERE b.approval_status = 'PENDING'
             ORDER BY b.request_date ASC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Barang yang lewat tanggal kembali tapi masih dipinjam
     */
    public function findOverdue(): array
    {
        $stmt = $this->db->prepare(
            "SELECT b.*, u.full_name, i.name AS item_name
             FROM borrowings b
             JOIN users u ON u.user_id = b.user_id
             JOIN items i ON i.item_id = b.item_id
             WHERE b.lending_status = 'SEDANG_DIPINJAM'
               AND b.expected_return_date < CURDATE()
             ORDER BY b.expected_return_date ASC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Admin approve/reject pengajuan peminjaman.
     * Saat APPROVED, lending_status otomatis jadi SEDANG_DIPINJAM
     * (pengurangan stok item dilakukan terpisah lewat Item::decreaseStock di controller/transaksi).
     */
    public function updateApprovalStatus(int $borrowingId, string $status, int $processedBy): bool
    {
        $data = [
            'approval_status' => $status,
            'processed_by'    => $processedBy,
        ];

        if ($status === 'APPROVED') {
            $data['lending_status'] = 'SEDANG_DIPINJAM';
        }

        return $this->update($borrowingId, $data);
    }

    public function markReturned(int $borrowingId): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE borrowings
             SET lending_status = 'SUDAH_KEMBALI', actual_return_date = NOW()
             WHERE borrowing_id = :id"
        );
        return $stmt->execute(['id' => $borrowingId]);
    }

    public function markOverdue(int $borrowingId): bool
    {
        return $this->update($borrowingId, ['lending_status' => 'JATUH_TEMPO']);
    }
}