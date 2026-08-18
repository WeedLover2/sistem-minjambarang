<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Item;
use App\Models\Category;

class InventoryController extends Controller
{
    protected Item $itemModel;
    protected Category $categoryModel;

    public function __construct()
    {
        $this->itemModel     = new Item();
        $this->categoryModel = new Category();
    }

    public function index(): void
    {
        $this->view('admin/inventory', [
            'items'      => $this->itemModel->allWithCategory(),
            'categories' => $this->categoryModel->all(),
        ]);
    }

    public function store(): void
    {
        $totalStock = (int) $this->input('total_stock');

        $this->itemModel->create([
            'category_id'     => (int) $this->input('category_id'),
            'name'            => $this->input('name'),
            'description'     => $this->input('description'),
            'total_stock'     => $totalStock,
            'available_stock' => $totalStock,
        ]);

        $this->redirect('/admin/inventory');
    }

    public function update(): void
    {
        $id = (int) $this->input('item_id');

        $this->itemModel->update($id, [
            'category_id' => (int) $this->input('category_id'),
            'name'        => $this->input('name'),
            'description' => $this->input('description'),
            'total_stock' => (int) $this->input('total_stock'),
        ]);

        $this->redirect('/admin/inventory');
    }

    public function destroy(): void
    {
        $id = (int) $this->input('item_id');
        $this->itemModel->delete($id);
        $this->redirect('/admin/inventory');
    }
}