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

    public function findForUserMonitor(int $userId): array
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
        return $this->findByApprovalStatus('PENDING');
    }

    public function findByApprovalStatus(string $status): array
    {
        $stmt = $this->db->prepare(
            "SELECT b.*, u.full_name, u.role, i.name AS item_name
             FROM borrowings b
             JOIN users u ON u.user_id = b.user_id
             JOIN items i ON i.item_id = b.item_id
             WHERE b.approval_status = :status
             ORDER BY b.request_date ASC"
        );
        $stmt->execute(['status' => $status]);
        return $stmt->fetchAll();
    }

    /**
     * Barang yang lewat tanggal kembali tapi masih dipinjam
     */
    public function findOverdue(): array
    {
        $stmt = $this->db->prepare(
            "SELECT b.*, u.full_name AS borrower_name, i.name AS item_name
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

    public function findActiveForMonitor(): array
    {
        $stmt = $this->db->query(
            "SELECT b.*, u.full_name AS borrower_name, i.name AS item_name
             FROM borrowings b
             JOIN users u ON u.user_id = b.user_id
             JOIN items i ON i.item_id = b.item_id
             WHERE b.approval_status = 'APPROVED'
               AND b.lending_status IN ('SEDANG_DIPINJAM', 'JATUH_TEMPO')
             ORDER BY b.expected_return_date ASC, b.request_date ASC"
        );

        return $stmt->fetchAll();
    }

    public function dashboardStats(): array
    {
        $stmt = $this->db->query(
            "SELECT
                COUNT(*) AS total,
                COALESCE(SUM(lending_status = 'SUDAH_KEMBALI'), 0) AS returned,
                COALESCE(SUM(lending_status IN ('SEDANG_DIPINJAM', 'JATUH_TEMPO')), 0) AS not_returned,
                COALESCE(SUM(
                    lending_status = 'JATUH_TEMPO'
                    OR (lending_status = 'SEDANG_DIPINJAM' AND expected_return_date < CURDATE())
                ), 0) AS overdue,
                COALESCE(SUM(approval_status = 'PENDING'), 0) AS pending,
                COALESCE(SUM(approval_status = 'APPROVED'), 0) AS approved,
                COALESCE(SUM(approval_status = 'REJECTED'), 0) AS rejected
             FROM borrowings"
        );

        return array_map('intval', $stmt->fetch() ?: []);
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