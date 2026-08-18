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
}
