<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\ItemProposal;

class ProposalController extends Controller
{
    protected ItemProposal $proposalModel;

    public function __construct()
    {
        $this->proposalModel = new ItemProposal();
    }

    public function index(): void
    {
        $this->view('admin/proposals', [
            'proposals' => $this->proposalModel->findPending(),
        ]);
    }

    public function approve(): void
    {
        $id = (int) $this->input('proposal_id');
        $this->proposalModel->updateStatus($id, 'APPROVED', $_SESSION['user_id']);
        $this->redirect('/admin/proposals');
    }

    public function reject(): void
    {
        $id = (int) $this->input('proposal_id');
        $this->proposalModel->updateStatus($id, 'REJECTED', $_SESSION['user_id']);
        $this->redirect('/admin/proposals');
    }
}