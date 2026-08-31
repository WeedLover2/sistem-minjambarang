<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Borrowing;
use App\Models\Item;
use App\Models\User;

class DashboardController extends Controller
{
    public function index(): void
    {
        $borrowingModel = new Borrowing();
        $itemModel      = new Item();
        $userModel      = new User();
        $stats = $borrowingModel->dashboardStats();

        $this->view('admin/dashboard', [
            'totalEquipment'   => $itemModel->totalStock(),
            'totalGuru'        => count($userModel->findByRole('GURU')),
            'totalSiswa'       => count($userModel->findByRole('MURID')),
            'totalBorrowing'   => $stats['total'],
            'returnedBorrowing' => $stats['returned'],
            'notReturnedBorrowing' => $stats['not_returned'],
            'overdueBorrowing' => $stats['overdue'],
            'pendingBorrowing' => $stats['pending'],
            'approvedBorrowing' => $stats['approved'],
            'rejectedBorrowing' => $stats['rejected'],
        ]);
    }
}