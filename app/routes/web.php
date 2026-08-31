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
$router->get('/', [\App\Controllers\LandingController::class, 'index']);
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->post('/logout', [AuthController::class, 'logout'], [AuthGuard::class]);

// Admin — role di DB: ADMIN
$router->get('/admin/dashboard', [DashboardController::class, 'index'], [AuthGuard::class, RoleGuard::class . ':ADMIN']);
$router->get('/admin/approvals', [AdminApprovalController::class, 'index'], [AuthGuard::class, RoleGuard::class . ':ADMIN']);
$router->post('/admin/approvals/{borrowing_id}/approve', [AdminApprovalController::class, 'approve'], [AuthGuard::class, RoleGuard::class . ':ADMIN']);
$router->post('/admin/approvals/{borrowing_id}/reject', [AdminApprovalController::class, 'reject'], [AuthGuard::class, RoleGuard::class . ':ADMIN']);
$router->get('/admin/proposals', [AdminProposalController::class, 'index'], [AuthGuard::class, RoleGuard::class . ':ADMIN']);
$router->post('/admin/proposals/{proposal_id}/approve', [AdminProposalController::class, 'approve'], [AuthGuard::class, RoleGuard::class . ':ADMIN']);
$router->post('/admin/proposals/{proposal_id}/reject', [AdminProposalController::class, 'reject'], [AuthGuard::class, RoleGuard::class . ':ADMIN']);
$router->get('/admin/inventory', [InventoryController::class, 'index'], [AuthGuard::class, RoleGuard::class . ':ADMIN']);
$router->get('/admin/inventory/master', [InventoryController::class, 'masterData'], [AuthGuard::class, RoleGuard::class . ':ADMIN']);
$router->get('/admin/inventory/create', [InventoryController::class, 'create'], [AuthGuard::class, RoleGuard::class . ':ADMIN']);
$router->post('/admin/inventory', [InventoryController::class, 'store'], [AuthGuard::class, RoleGuard::class . ':ADMIN']);
$router->post('/admin/inventory/categories', [InventoryController::class, 'storeCategory'], [AuthGuard::class, RoleGuard::class . ':ADMIN']);
$router->post('/admin/inventory/categories/delete', [InventoryController::class, 'deleteCategory'], [AuthGuard::class, RoleGuard::class . ':ADMIN']);
$router->post('/admin/inventory/jurusan', [InventoryController::class, 'storeJurusan'], [AuthGuard::class, RoleGuard::class . ':ADMIN']);
$router->post('/admin/inventory/jurusan/delete', [InventoryController::class, 'deleteJurusan'], [AuthGuard::class, RoleGuard::class . ':ADMIN']);
$router->post('/admin/inventory/{item_id}/toggle-stock', [InventoryController::class, 'toggleStock'], [AuthGuard::class, RoleGuard::class . ':ADMIN']);
$router->get('/admin/overdue', [OverdueController::class, 'index'], [AuthGuard::class, RoleGuard::class . ':ADMIN']);
$router->post('/admin/overdue/fine', [OverdueController::class, 'updateFine'], [AuthGuard::class, RoleGuard::class . ':ADMIN']);
$router->post('/admin/overdue/{borrowing_id}/mark-overdue', [OverdueController::class, 'markOverdue'], [AuthGuard::class, RoleGuard::class . ':ADMIN']);
$router->post('/admin/overdue/{borrowing_id}/return', [OverdueController::class, 'returnItem'], [AuthGuard::class, RoleGuard::class . ':ADMIN']);
$router->get('/admin/users', [UserController::class, 'index'], [AuthGuard::class, RoleGuard::class . ':ADMIN']);
$router->get('/admin/users/create', [UserController::class, 'create'], [AuthGuard::class, RoleGuard::class . ':ADMIN']);
$router->post('/admin/users', [UserController::class, 'store'], [AuthGuard::class, RoleGuard::class . ':ADMIN']);
$router->get('/admin/users/{user_id}/edit', [UserController::class, 'edit'], [AuthGuard::class, RoleGuard::class . ':ADMIN']);
$router->post('/admin/users/{user_id}', [UserController::class, 'update'], [AuthGuard::class, RoleGuard::class . ':ADMIN']);
$router->post('/admin/users/{user_id}/delete', [UserController::class, 'destroy'], [AuthGuard::class, RoleGuard::class . ':ADMIN']);

// Guru — role di DB: GURU
$router->get('/guru/catalog', [GuruCatalogController::class, 'index'], [AuthGuard::class, RoleGuard::class . ':GURU']);
$router->get('/guru/catalog/{item_id}/borrow', [GuruCatalogController::class, 'borrowForm'], [AuthGuard::class, RoleGuard::class . ':GURU']);
$router->post('/guru/catalog/{item_id}/borrow', [GuruApprovalController::class, 'store'], [AuthGuard::class, RoleGuard::class . ':GURU']);
$router->get('/guru/my-approvals', [GuruApprovalController::class, 'index'], [AuthGuard::class, RoleGuard::class . ':GURU']);
$router->get('/guru/proposals', [GuruProposalController::class, 'index'], [AuthGuard::class, RoleGuard::class . ':GURU']);

// Siswa — role di DB: MURID (path tetap /siswa/... sesuai spesifikasi halaman)
$router->get('/siswa/catalog', [SiswaCatalogController::class, 'index'], [AuthGuard::class, RoleGuard::class . ':MURID']);
$router->get('/siswa/catalog/{item_id}/borrow', [SiswaCatalogController::class, 'borrowForm'], [AuthGuard::class, RoleGuard::class . ':MURID']);
$router->post('/siswa/catalog/{item_id}/borrow', [SiswaApprovalController::class, 'store'], [AuthGuard::class, RoleGuard::class . ':MURID']);
$router->get('/siswa/my-approvals', [SiswaApprovalController::class, 'index'], [AuthGuard::class, RoleGuard::class . ':MURID']);
$router->get('/siswa/proposals', [SiswaProposalController::class, 'index'], [AuthGuard::class, RoleGuard::class . ':MURID']);
$router->post('/siswa/proposals', [SiswaProposalController::class, 'store'], [AuthGuard::class, RoleGuard::class . ':MURID']);