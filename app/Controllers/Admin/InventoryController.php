<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Item;
use App\Models\Category;
use App\Models\Jurusan;

class InventoryController extends Controller
{
    protected Item $itemModel;
    protected Category $categoryModel;
    protected Jurusan $jurusanModel;

    public function __construct()
    {
        $this->itemModel     = new Item();
        $this->categoryModel = new Category();
        $this->jurusanModel  = new Jurusan();
    }

    public function index(): void
    {
        $this->view('admin/inventory', [
            'items'      => $this->itemModel->allWithCategory(),
            'categories' => $this->categoryModel->all(),
        ]);
    }

    public function masterData(): void
    {
        $this->view('admin/inventory-master', [
            'categories' => $this->categoryModel->all('name'),
            'jurusan'    => $this->jurusanModel->all('name'),
        ]);
    }

    public function create(): void
    {
        $this->view('admin/inventory-create', [
            'categories' => $this->categoryModel->all('name'),
            'jurusan'    => $this->jurusanModel->all('name'),
        ]);
    }

    public function store(): void
    {
        $totalStock = (int) $this->input('total_stock');
        $jurusanId  = $this->input('jurusan_id');

        $this->itemModel->create([
            'category_id'     => (int) $this->input('category_id'),
            'jurusan_id'      => $jurusanId !== '' ? (int) $jurusanId : null,
            'name'            => $this->input('name'),
            'description'     => $this->input('description'),
            'location'        => trim((string) $this->input('location', '')),
            'total_stock'     => $totalStock,
            'available_stock' => $totalStock,
        ]);

        $this->redirect('/admin/inventory');
    }

    public function update(): void
    {
        $id = (int) $this->input('item_id');
        $jurusanId = $this->input('jurusan_id');

        $this->itemModel->update($id, [
            'category_id' => (int) $this->input('category_id'),
            'jurusan_id'  => $jurusanId !== '' ? (int) $jurusanId : null,
            'name'        => $this->input('name'),
            'description' => $this->input('description'),
            'location'    => trim((string) $this->input('location', '')),
            'total_stock' => (int) $this->input('total_stock'),
        ]);

        $this->redirect('/admin/inventory');
    }

    public function storeCategory(): void
    {
        $name = trim((string) $this->input('category_name'));
        if ($name !== '') {
            $this->categoryModel->create([
                'name' => $name,
                'description' => trim((string) $this->input('category_description', '')),
            ]);
        }

        $this->redirect('/admin/inventory/master');
    }

    public function storeJurusan(): void
    {
        $name = trim((string) $this->input('jurusan_name'));
        if ($name !== '') {
            $this->jurusanModel->create([
                'name' => $name,
                'description' => trim((string) $this->input('jurusan_description', '')),
            ]);
        }

        $this->redirect('/admin/inventory/master');
    }

    public function deleteCategory(): void
    {
        $id = (int) $this->input('category_id');
        
        if ($id > 0) {
            // Cek apakah ada items yang menggunakan kategori ini
            $dependentCount = $this->itemModel->countByCategory($id);
            
            if ($dependentCount > 0) {
                // Jangan delete, redirect dengan pesan error
                $this->view('admin/inventory-master', [
                    'categories' => $this->categoryModel->all('name'),
                    'jurusan'    => $this->jurusanModel->all('name'),
                    'error'      => "Tidak dapat menghapus kategori ini. Ada {$dependentCount} item yang masih menggunakan kategori tersebut. Silakan hapus atau ubah kategori item terlebih dahulu.",
                ]);
                return;
            }
            
            $this->categoryModel->delete($id);
        }

        $this->redirect('/admin/inventory/master');
    }

    public function deleteJurusan(): void
    {
        $id = (int) $this->input('jurusan_id');
        
        if ($id > 0) {
            // Cek apakah ada items yang menggunakan jurusan ini
            $dependentCount = $this->itemModel->countByJurusan($id);
            
            if ($dependentCount > 0) {
                // Jangan delete, redirect dengan pesan error
                $this->view('admin/inventory-master', [
                    'categories' => $this->categoryModel->all('name'),
                    'jurusan'    => $this->jurusanModel->all('name'),
                    'error'      => "Tidak dapat menghapus jurusan ini. Ada {$dependentCount} item yang masih menggunakan jurusan tersebut. Silakan hapus atau ubah jurusan item terlebih dahulu.",
                ]);
                return;
            }
            
            $this->jurusanModel->delete($id);
        }

        $this->redirect('/admin/inventory/master');
    }

    public function destroy(): void
    {
        $id = (int) $this->input('item_id');
        $this->itemModel->delete($id);
        $this->redirect('/admin/inventory');
    }

    public function toggleStock(): void
    {
        $id = (int) $this->input('item_id');
        $item = $this->itemModel->find($id);

        if ($item) {
            $availableStock = (int) $item['available_stock'] > 0 ? 0 : (int) $item['total_stock'];
            $this->itemModel->update($id, ['available_stock' => $availableStock]);
        }

        $this->redirect('/admin/inventory');
    }
}