<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Borrowing;
use App\Models\Setting;

class OverdueController extends Controller
{
    protected Borrowing $borrowingModel;
    protected Setting $settingModel;

    public function __construct()
    {
        $this->borrowingModel = new Borrowing();
        $this->settingModel = new Setting();
    }

    public function index(): void
    {
        $this->view('admin/overdue', [
            'active' => $this->borrowingModel->findActiveForMonitor(),
            'finePerDay' => $this->settingModel->get('fine_per_day', 2000),
        ]);
    }

    public function updateFine(): void
    {
        $finePerDay = max(0, (int) $this->input('fine_per_day', 0));
        $this->settingModel->set('fine_per_day', (string) $finePerDay);
        $this->redirect('/admin/overdue');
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