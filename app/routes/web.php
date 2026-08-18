<?php
use App\Controllers\AuthController;
use App\Controllers\Admin\{DashboardController, ApprovalController as AdminApprovalController,
    ProposalController as AdminProposalController, InventoryController, OverdueController, UserController};
use App\Controllers\Guru\{CatalogController as GuruCatalogController,
    ApprovalController as GuruApprovalController, ProposalController as GuruProposalController};
use App\Controllers\Siswa\{CatalogController as SiswaCatalogController,
    ApprovalController as SiswaApprovalController, ProposalController as SiswaProposalController};
use App\Middleware\{AuthGuard, RoleGuard};

// Public
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->post('/logout', [AuthController::class, 'logout'], [AuthGuard::class]);

// Admin — role di DB: ADMIN
$router->get('/admin/dashboard', [DashboardController::class, 'index'], [AuthGuard::class, RoleGuard::class . ':ADMIN']);
$router->get('/admin/approvals', [AdminApprovalController::class, 'index'], [AuthGuard::class, RoleGuard::class . ':ADMIN']);
$router->get('/admin/proposals', [AdminProposalController::class, 'index'], [AuthGuard::class, RoleGuard::class . ':ADMIN']);
$router->get('/admin/inventory', [InventoryController::class, 'index'], [AuthGuard::class, RoleGuard::class . ':ADMIN']);
$router->get('/admin/overdue', [OverdueController::class, 'index'], [AuthGuard::class, RoleGuard::class . ':ADMIN']);
$router->get('/admin/users', [UserController::class, 'index'], [AuthGuard::class, RoleGuard::class . ':ADMIN']);

// Guru — role di DB: GURU
$router->get('/guru/catalog', [GuruCatalogController::class, 'index'], [AuthGuard::class, RoleGuard::class . ':GURU']);
$router->get('/guru/my-approvals', [GuruApprovalController::class, 'index'], [AuthGuard::class, RoleGuard::class . ':GURU']);
$router->get('/guru/proposals', [GuruProposalController::class, 'index'], [AuthGuard::class, RoleGuard::class . ':GURU']);

// Siswa — role di DB: MURID (path tetap /siswa/... sesuai spesifikasi halaman)
$router->get('/siswa/catalog', [SiswaCatalogController::class, 'index'], [AuthGuard::class, RoleGuard::class . ':MURID']);
$router->get('/siswa/my-approvals', [SiswaApprovalController::class, 'index'], [AuthGuard::class, RoleGuard::class . ':MURID']);
$router->get('/siswa/proposals', [SiswaProposalController::class, 'index'], [AuthGuard::class, RoleGuard::class . ':MURID']);