<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Borrowing;
use App\Models\Item;

class ApprovalController extends Controller
{
    protected Borrowing $borrowingModel;
    protected Item $itemModel;

    public function __construct()
    {
        $this->borrowingModel = new Borrowing();
        $this->itemModel      = new Item();
    }

    public function index(): void
    {
        $this->view('admin/approvals', [
            'pending'  => $this->borrowingModel->findPendingApprovals(),
            'rejected' => $this->borrowingModel->findByApprovalStatus('REJECTED'),
            'approved' => $this->borrowingModel->findByApprovalStatus('APPROVED'),
        ]);
    }

    public function approve(): void
    {
        $id        = (int) $this->input('borrowing_id');
        $borrowing = $this->borrowingModel->find($id);

        // Hanya approve kalau stok tersedia mencukupi
        if ($borrowing && $this->itemModel->decreaseStock($borrowing['item_id'], $borrowing['quantity'])) {
            $this->borrowingModel->updateApprovalStatus($id, 'APPROVED', $_SESSION['user_id']);
        }

        $this->redirect('/admin/approvals');
    }

    public function reject(): void
    {
        $id = (int) $this->input('borrowing_id');
        $this->borrowingModel->updateApprovalStatus($id, 'REJECTED', $_SESSION['user_id']);
        $this->redirect('/admin/approvals');
    }
}