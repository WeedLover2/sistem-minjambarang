<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Borrowing;

class OverdueController extends Controller
{
    protected Borrowing $borrowingModel;

    public function __construct()
    {
        $this->borrowingModel = new Borrowing();
    }

    public function index(): void
    {
        $this->view('admin/overdue', [
            'overdue' => $this->borrowingModel->findOverdue(),
        ]);
    }

    public function markOverdue(): void
    {
        $id = (int) $this->input('borrowing_id');
        $this->borrowingModel->markOverdue($id);
        $this->redirect('/admin/overdue');
    }
}