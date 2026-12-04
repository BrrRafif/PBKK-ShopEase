<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * Tampilan manajemen produk. Penyimpanan dan upload gambar
 * ditambahkan pada pertemuan CRUD database.
 */
class ProductController extends BaseController
{
    public function index()
    {
        $keyword    = trim((string) $this->request->getGet('q'));
        $idCategory = (int) $this->request->getGet('category');

        $products = array_filter((new ProductModel())->findAll(), static function ($p) use ($keyword, $idCategory) {
            return ($keyword === '' || stripos($p['name'], $keyword) !== false)
                && ($idCategory === 0 || $p['id_category'] === $idCategory);
        });

        return view('admin/products/index', [
            'title'      => 'Produk',
            'products'   => array_values($products),
            'categories' => (new CategoryModel())->findAll(),
            'keyword'    => $keyword,
            'idCategory' => $idCategory,
        ]);
    }

    public function create()
    {
        return view('admin/products/create', [
            'title'      => 'Tambah Produk',
            'product'    => null,
            'categories' => (new CategoryModel())->findAll(),
        ]);
    }

    public function edit(int $id)
    {
        $product = (new ProductModel())->find($id);

        if ($product === null) {
            throw PageNotFoundException::forPageNotFound('Produk tidak ditemukan.');
        }

        return view('admin/products/edit', [
            'title'      => 'Ubah Produk',
            'product'    => $product,
            'categories' => (new CategoryModel())->findAll(),
        ]);
    }
}
