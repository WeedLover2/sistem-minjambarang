<?php

namespace App\Controllers\Siswa;

use App\Core\Controller;
use App\Models\Item;
use App\Models\Jurusan;

class CatalogController extends Controller
{
    protected Item $itemModel;
    protected Jurusan $jurusanModel;

    public function __construct()
    {
        $this->itemModel = new Item();
        $this->jurusanModel = new Jurusan();
    }

    public function index(): void
    {
        $selectedJurusan = trim((string) $this->input('jurusan', ''));

        $this->view('siswa/catalog', [
            'items' => $this->itemModel->allWithCategory($selectedJurusan),
            'jurusanList' => $this->jurusanModel->all('name'),
            'selectedJurusan' => $selectedJurusan,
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
