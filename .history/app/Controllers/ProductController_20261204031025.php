<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ProductController extends BaseController
{
    protected int $perPage = 8;

    /**
     * /catalog dan /catalog/{slug-kategori}
     * Parameter GET: q (kata kunci), sort, page.
     */
    public function catalog(?string $categorySlug = null)
    {
        $categoryModel = new CategoryModel();
        $category      = null;

        if ($categorySlug !== null) {
            $category = $categoryModel->findBySlug($categorySlug);

            if ($category === null || (int) $category['is_active'] !== 1) {
                throw PageNotFoundException::forPageNotFound('Kategori tidak ditemukan.');
            }
        }

        $keyword = trim((string) $this->request->getGet('q'));
        $sort    = (string) $this->request->getGet('sort');
        $sort    = in_array($sort, ['newest', 'price_asc', 'price_desc', 'bestseller'], true) ? $sort : 'newest';

        $results = (new ProductModel())->search($keyword, $category['id_category'] ?? null, $sort);

        // Pagination sederhana untuk data array
        $total      = count($results);
        $totalPages = max(1, (int) ceil($total / $this->perPage));
        $page       = min(max(1, (int) $this->request->getGet('page')), $totalPages);

        return view('frontend/catalog', [
            'title'      => $category['name'] ?? 'Katalog',
            'products'   => array_slice($results, ($page - 1) * $this->perPage, $this->perPage),
            'categories' => $categoryModel->findActive(),
            'category'   => $category,
            'keyword'    => $keyword,
            'sort'       => $sort,
            'total'      => $total,
            'page'       => $page,
            'totalPages' => $totalPages,
        ]);
    }

    /**
     * /product/{slug}
     */
    public function detail(string $slug)
    {
        $productModel = new ProductModel();
        $product      = $productModel->findBySlug($slug);

        if ($product === null) {
            throw PageNotFoundException::forPageNotFound('Produk tidak ditemukan.');
        }

        return view('frontend/product_detail', [
            'title'   => $product['name'],
            'product' => $product,
            'related' => $productModel->related($product),
        ]);
    }
}
