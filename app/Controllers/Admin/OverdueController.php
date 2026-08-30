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
            'active' => $this->borrowingModel->findActiveForMonitor(),
        ]);
    }

    public function markOverdue(): void
    {
        $id = (int) $this->input('borrowing_id');
        $this->borrowingModel->markOverdue($id);
        $this->redirect('/admin/overdue');
    }

    public function returnItem(): void
    {
        $id = (int) $this->input('borrowing_id');
        $borrowing = $this->borrowingModel->find($id);

        if ($borrowing && $borrowing['lending_status'] !== 'SUDAH_KEMBALI') {
            $this->borrowingModel->markReturned($id);
            (new \App\Models\Item())->increaseStock((int) $borrowing['item_id'], (int) $borrowing['quantity']);
        }

        $this->redirect('/admin/overdue');
    }
}