<?php

namespace App\Controllers\Siswa;

use App\Core\Controller;
use App\Models\Borrowing;

class ApprovalController extends Controller
{
    protected Borrowing $borrowingModel;

    public function __construct()
    {
        $this->borrowingModel = new Borrowing();
    }

    public function index(): void
    {
        $borrowings = $this->borrowingModel->findForUserMonitor((int) $_SESSION['user_id']);

        $this->view('siswa/my-approvals', [
            'requests' => $borrowings,
            'borrowings' => $borrowings,
        ]);
    }

    public function store(): void
    {
        $expectedReturnDate = $this->input('expected_return_date');
        
        // Validasi: tanggal harus di masa depan
        if ($expectedReturnDate <= date('Y-m-d')) {
            $this->view('siswa/borrow-form', [
                'borrowItem' => (new \App\Models\Item())->find((int) $this->input('item_id')),
                'error' => 'Tanggal pengembalian harus di masa depan (besok atau lebih).',
            ]);
            return;
        }
        
        $this->borrowingModel->create([
            'user_id'               => $_SESSION['user_id'],
            'item_id'                => (int) $this->input('item_id'),
            'quantity'               => (int) $this->input('quantity'),
            'expected_return_date'   => $expectedReturnDate,
        ]);

        $this->redirect('/siswa/my-approvals');
    }
}