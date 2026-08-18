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
        // Restricted: hanya data milik user login
        $this->view('siswa/my-approvals', [
            'borrowings' => $this->borrowingModel->findByUser($_SESSION['user_id']),
        ]);
    }

    public function store(): void
    {
        $this->borrowingModel->create([
            'user_id'               => $_SESSION['user_id'],
            'item_id'                => (int) $this->input('item_id'),
            'quantity'               => (int) $this->input('quantity'),
            'expected_return_date'   => $this->input('expected_return_date'),
        ]);

        $this->redirect('/siswa/my-approvals');
    }
}