<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Borrowing;
use App\Models\ItemProposal;
use App\Models\Item;

class DashboardController extends Controller
{
    public function index(): void
    {
        $borrowingModel = new Borrowing();
        $proposalModel  = new ItemProposal();
        $itemModel      = new Item();

        $this->view('admin/dashboard', [
            'pendingApprovals' => count($borrowingModel->findPendingApprovals()),
            'pendingProposals' => count($proposalModel->findPending()),
            'overdueItems'     => count($borrowingModel->findOverdue()),
            'totalItems'       => count($itemModel->all()),
        ]);
    }
}