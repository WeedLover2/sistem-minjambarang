<?php

namespace App\Controllers\Guru;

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
        $this->view('guru/catalog', [
            'items' => $this->itemModel->allWithCategory(),
        ]);
    }
}