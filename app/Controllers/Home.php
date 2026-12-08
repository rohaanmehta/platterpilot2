<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index($id = null)
    {
        $menu = null;
        $bestsellers = [];
        $categories = [];

        if ($id !== null) {
            $menu = db_connect()
                ->table('menus')
                ->where('id', $id)
                ->get()
                ->getRowArray();

            if ($menu !== null && (int) ($menu['bestseller_active'] ?? 0) === 1) {
                $bestsellers = db_connect()
                    ->table('products')
                    ->where('menu_id', $id)
                    ->where('is_visible', 1)
                    ->where('best_seller', 1)
                    ->get()
                    ->getResultArray();
            }

            $categories = [];

            $result = db_connect()
                ->table('categories c')
                ->select('c.id AS category_id, c.menu_categories AS category_name, p.id AS product_id, p.product_name AS product_name, p.product_price AS product_price, p.is_nonveg AS is_nonveg, p.product_description AS product_description')
                ->join('products p', 'p.category_id = c.id', 'left')
                ->where('c.menu_id', $id)
                ->where('c.category_visibility', 1)
                ->orderBy('c.id', 'ASC')
                ->get()
                ->getResultArray();

            foreach ($result as $row) {
                $categoryId = $row['category_id'];

                if (!isset($categories[$categoryId])) {
                    $categories[$categoryId] = [
                        'id' => $categoryId,
                        'name' => $row['category_name'],
                        'products' => []
                    ];
                }

                if ($row['product_id'] !== null) {
                    $categories[$categoryId]['products'][] = [
                        'id' => $row['product_id'],
                        'name' => $row['product_name'],
                        'product_price' => $row['product_price'],
                        'is_nonveg' => $row['is_nonveg'],
                        'product_description' => $row['product_description']
                    ];
                }
            }

            $categories = array_values($categories);

            // echo '<pre>';print_r($categories); echo '</pre>';  exit;
        }

        return view('welcome_message', ['menu' => $menu, 'bestsellers' => $bestsellers, 'categories' => $categories]);
    }

    public function test()
    {
        $session = session();

        return view('index', [
            'authUser' => $session->get('auth_user'),
            'authForm' => $session->getFlashdata('auth_form'),
            'authErrors' => $session->getFlashdata('auth_errors') ?? [],
            'authMessage' => $session->getFlashdata('auth_message'),
            'authOld' => $session->getFlashdata('auth_old') ?? [],
        ]);
    }
}
