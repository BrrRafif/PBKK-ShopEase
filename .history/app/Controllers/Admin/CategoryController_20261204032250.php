<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * Tampilan CRUD kategori. Method store, update, dan delete
 * ditambahkan pada pertemuan CRUD database.
 */
class CategoryController extends BaseController
{
    public function index()
    {
        $counts = [];

        foreach ((new ProductModel())->findAll() as $product) {
            $counts[$product['id_category']] = ($counts[$product['id_category']] ?? 0) + 1;
        }

        return view('admin/categories/index', [
            'title'      => 'Kategori',
            'categories' => (new CategoryModel())->findAll(),
            'counts'     => $counts,
        ]);
    }

    public function create()
    {
        return view('admin/categories/create', [
            'title'    => 'Tambah Kategori',
            'category' => null,
        ]);
    }

    public function edit(int $id)
    {
        $category = (new CategoryModel())->find($id);

        if ($category === null) {
            throw PageNotFoundException::forPageNotFound('Kategori tidak ditemukan.');
        }

        return view('admin/categories/edit', [
            'title'    => 'Ubah Kategori',
            'category' => $category,
        ]);
    }
}
