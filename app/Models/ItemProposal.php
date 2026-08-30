<?php

namespace App\Models;

class ItemProposal extends Model
{
    protected string $table = 'item_proposals';

    protected function primaryKey(): string
    {
        return 'proposal_id';
    }

    /**
     * Riwayat usulan milik satu user login
     */
    public function findByUser(int $userId): array
    {
        return $this->where('user_id', $userId);
    }

    /**
     * Antrian usulan yang belum diproses Admin
     */
    public function findPending(): array
    {
        $stmt = $this->db->prepare(
            "SELECT p.*, u.full_name, u.role
             FROM item_proposals p
             JOIN users u ON u.user_id = p.user_id
             WHERE p.status = 'PENDING'
             ORDER BY p.submitted_at ASC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function updateStatus(int $proposalId, string $status, int $processedBy): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE item_proposals
             SET status = :status, processed_by = :processed_by, processed_at = NOW()
             WHERE proposal_id = :id"
        );

        return $stmt->execute([
            'status'       => $status,
            'processed_by' => $processedBy,
            'id'           => $proposalId,
        ]);
    }
}
