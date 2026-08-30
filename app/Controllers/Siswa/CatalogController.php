<?php

namespace App\Controllers\Siswa;

use App\Core\Controller;
use App\Models\Item;

class CatalogController extends Controller
{
    protected Item $itemModel;

    public function __construct()
    {
        $this->itemModel = new Item();
    }

    public function index(): void
    {
        $this->view('siswa/catalog', [
            'items' => $this->itemModel->allWithCategory(),
        ]);
    }

    public function borrowForm(): void
    {
        $item = $this->itemModel->find((int) $this->input('item_id'));

        if (!$item || (int) $item['available_stock'] < 1) {
            http_response_code(404);
            require __DIR__ . '/../../Views/errors/404.php';
            return;
        }

        $this->view('siswa/borrow-form', ['borrowItem' => $item]);
    }
}
