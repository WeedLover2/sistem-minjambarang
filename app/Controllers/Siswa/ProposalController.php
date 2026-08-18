<?php

namespace App\Controllers\Siswa;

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
        $this->view('siswa/proposals', [
            'proposals' => $this->proposalModel->findByUser($_SESSION['user_id']),
        ]);
    }

    public function store(): void
    {
        $this->proposalModel->create([
            'user_id'       => $_SESSION['user_id'],
            'item_name'     => $this->input('item_name'),
            'justification' => $this->input('justification'),
        ]);

        $this->redirect('/siswa/proposals');
    }
}