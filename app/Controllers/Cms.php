<?php

namespace App\Controllers;

class Cms extends BaseController
{
    public function dashboard()
    {
        if (!$this->ensureAuthenticated()) {
            return redirect()->to(site_url('/'));
        }

        $menus = $this->ownedMenus();
        $menuIds = array_column($menus, 'id');
        $counts = ['menus' => count($menus), 'categories' => 0, 'products' => 0];

        if ($menuIds !== []) {
            $counts['categories'] = db_connect()->table('categories')->whereIn('menu_id', $menuIds)->countAllResults();
            $counts['products'] = db_connect()->table('products')->whereIn('menu_id', $menuIds)->countAllResults();
        }

        return $this->render('dashboard', ['counts' => $counts]);
    }

    public function profile()
    {
        if (!$this->ensureAuthenticated()) {
            return redirect()->to(site_url('/'));
        }

        $user = session()->get('auth_user');
        $profile = db_connect()->table('users')
            ->select('name, email, number')
            ->where('id', $user['id'])
            ->get()
            ->getRowArray();

        return $this->render('profile', ['profile' => $profile ?? $user]);
    }

    public function menuSettings()
    {
        if (!$this->ensureAuthenticated()) {
            return redirect()->to(site_url('/'));
        }

        $menus = $this->ownedMenus();
        return $this->render('menu-settings', [
            'menus' => $menus,
            'selectedMenu' => $menus[0] ?? null,
        ]);
    }

    public function saveMenuSettings()
    {
        if (!$this->ensureAuthenticated()) {
            return redirect()->to(site_url('/'));
        }

        $menuId = filter_var($this->request->getPost('menu_id'), FILTER_VALIDATE_INT);
        $menuName = $this->postString('menu_name');
        $tagLine = $this->postString('tag_line');
        $menuLogo = $this->postString('menu_logo');
        $menuCurrency = $this->postString('menu_currency');
        $user = session()->get('auth_user');
        $existingMenu = $this->ownedMenus()[0] ?? null;

        if (
            ($existingMenu !== null && ($menuId === false || (int) $existingMenu['id'] !== $menuId))
            || ($existingMenu === null && $menuId !== false && $menuId !== null)
        ) {
            return $this->backWithMessage('This account can manage only its own menu.', 'error', 'cms/menu-settings');
        }

        if ($menuName === '' || mb_strlen($menuName, 'UTF-8') > 100 || mb_strlen($tagLine, 'UTF-8') > 255 || mb_strlen($menuLogo, 'UTF-8') > 255) {
            return $this->backWithMessage('Enter a menu name up to 100 characters, a tagline up to 255 characters, and a logo path up to 255 characters.', 'error', 'cms/menu-settings');
        }

        if ($menuCurrency !== 'INR') {
            return $this->backWithMessage('INR is the only available currency.', 'error', 'cms/menu-settings');
        }

        $values = [
            'menu_name' => $menuName,
            'tag_line' => $tagLine,
            'menu_logo' => $menuLogo,
            'menu_currency' => $menuCurrency,
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        $db = db_connect();

        if ($existingMenu !== null) {
            $db->table('menus')
                ->where('id', $existingMenu['id'])
                ->where('userid', $user['id'])
                ->update($values);
        } else {
            $values += [
                'userid' => $user['id'],
                'created_at' => date('Y-m-d H:i:s'),
            ];
            $db->table('menus')->insert($values);
        }

        return $this->backWithMessage('Menu settings saved.', 'success', 'cms/menu-settings');
    }

    public function products()
    {
        if (!$this->ensureAuthenticated()) {
            return redirect()->to(site_url('/'));
        }

        $menus = $this->ownedMenus();
        $menuIds = array_column($menus, 'id');
        $products = [];
        $categories = [];
        $editing = null;

        if ($menuIds !== []) {
            $products = db_connect()->table('products p')
                ->select('p.id, p.menu_id, p.category_id, p.product_name, p.product_description, p.product_price, p.is_nonveg, p.best_seller, p.is_visible, c.menu_categories AS category_name, m.menu_name')
                ->join('categories c', 'c.id = p.category_id', 'left')
                ->join('menus m', 'm.id = p.menu_id')
                ->whereIn('p.menu_id', $menuIds)
                ->orderBy('p.id', 'DESC')
                ->get()
                ->getResultArray();

            $categories = db_connect()->table('categories')
                ->whereIn('menu_id', $menuIds)
                ->orderBy('menu_id', 'ASC')
                ->orderBy('menu_categories', 'ASC')
                ->get()
                ->getResultArray();

            $editId = filter_var($this->request->getGet('edit'), FILTER_VALIDATE_INT);
            if ($editId !== false && $editId !== null) {
                $editing = db_connect()->table('products')
                    ->where('id', $editId)
                    ->whereIn('menu_id', $menuIds)
                    ->get()
                    ->getRowArray();
            }
        }

        return $this->render('products', [
            'menus' => $menus,
            'categories' => $categories,
            'products' => $products,
            'editing' => $editing,
        ]);
    }

    public function saveProduct()
    {
        if (!$this->ensureAuthenticated()) {
            return redirect()->to(site_url('/'));
        }

        $db = db_connect();
        $name = $this->postString('product_name');
        $description = $this->postString('product_description');
        $price = $this->postString('product_price');
        $menuId = filter_var($this->request->getPost('menu_id'), FILTER_VALIDATE_INT);
        $categoryId = filter_var($this->request->getPost('category_id'), FILTER_VALIDATE_INT);
        $editId = filter_var($this->request->getPost('id'), FILTER_VALIDATE_INT);

        if ($name === '' || mb_strlen($name, 'UTF-8') > 150 || !is_numeric($price) || (float) $price < 0) {
            return $this->backWithMessage('Enter a product name and a valid non-negative price.', 'error', 'cms/products');
        }

        $menu = $this->ownedMenu($menuId);
        $category = $categoryId !== false && $categoryId !== null
            ? $db->table('categories')->where('id', $categoryId)->where('menu_id', $menuId)->get()->getRowArray()
            : null;

        if ($menu === null || $category === null) {
            return $this->backWithMessage('Choose a menu and category that belong to your account.', 'error', 'cms/products');
        }

        $values = [
            'menu_id' => $menuId,
            'category_id' => $categoryId,
            'product_name' => $name,
            'product_description' => $description,
            'product_price' => $price,
            'is_nonveg' => $this->request->getPost('is_nonveg') === '1' ? 1 : 0,
            'best_seller' => $this->request->getPost('best_seller') === '1' ? 1 : 0,
            'is_visible' => $this->request->getPost('is_visible') === '1' ? 1 : 0,
        ];

        if ($editId !== false && $editId !== null) {
            $ownedProduct = $db->table('products')->where('id', $editId)->whereIn('menu_id', array_column($this->ownedMenus(), 'id'))->countAllResults();
            if ($ownedProduct === 0) {
                return $this->backWithMessage('That product could not be found.', 'error', 'cms/products');
            }

            $db->table('products')->where('id', $editId)->update($values);
            return $this->backWithMessage('Product updated.', 'success', 'cms/products');
        }

        $values['product_image'] = '';
        $values['created_at'] = date('Y-m-d H:i:s');
        $db->table('products')->insert($values);

        return $this->backWithMessage('Product added.', 'success', 'cms/products');
    }

    public function deleteProduct($id)
    {
        if (!$this->ensureAuthenticated()) {
            return redirect()->to(site_url('/'));
        }

        $menuIds = array_column($this->ownedMenus(), 'id');
        $productId = filter_var($id, FILTER_VALIDATE_INT);
        if ($productId !== false && $productId !== null && $menuIds !== []) {
            db_connect()->table('products')->where('id', $productId)->whereIn('menu_id', $menuIds)->delete();
            session()->setFlashdata('cms_notice', 'Product deleted.');
            session()->setFlashdata('cms_notice_type', 'success');
        }

        return redirect()->to(site_url('cms/products'));
    }

    public function categories()
    {
        if (!$this->ensureAuthenticated()) {
            return redirect()->to(site_url('/'));
        }

        $menus = $this->ownedMenus();
        $menuIds = array_column($menus, 'id');
        $categories = [];
        $editing = null;

        if ($menuIds !== []) {
            $categories = db_connect()->table('categories c')
                ->select('c.id, c.menu_id, c.menu_categories, c.created_at, m.menu_name, COUNT(p.id) AS product_count')
                ->join('menus m', 'm.id = c.menu_id')
                ->join('products p', 'p.category_id = c.id', 'left')
                ->whereIn('c.menu_id', $menuIds)
                ->groupBy('c.id, c.menu_id, c.menu_categories, c.created_at, m.menu_name')
                ->orderBy('c.menu_id', 'ASC')
                ->orderBy('c.id', 'ASC')
                ->get()
                ->getResultArray();

            $editId = filter_var($this->request->getGet('edit'), FILTER_VALIDATE_INT);
            if ($editId !== false && $editId !== null) {
                $editing = db_connect()->table('categories')
                    ->where('id', $editId)
                    ->whereIn('menu_id', $menuIds)
                    ->get()
                    ->getRowArray();
            }
        }

        return $this->render('categories', [
            'menus' => $menus,
            'categories' => $categories,
            'editing' => $editing,
        ]);
    }

    public function saveCategory()
    {
        if (!$this->ensureAuthenticated()) {
            return redirect()->to(site_url('/'));
        }

        $name = $this->postString('menu_categories');
        $menuId = filter_var($this->request->getPost('menu_id'), FILTER_VALIDATE_INT);
        $editId = filter_var($this->request->getPost('id'), FILTER_VALIDATE_INT);

        if ($name === '' || mb_strlen($name, 'UTF-8') > 100 || $this->ownedMenu($menuId) === null) {
            return $this->backWithMessage('Enter a category name and choose one of your menus.', 'error', 'cms/categories');
        }

        $values = ['menu_id' => $menuId, 'menu_categories' => $name, 'updated_at' => date('Y-m-d H:i:s')];
        $db = db_connect();

        if ($editId !== false && $editId !== null) {
            $existingCategory = $db->table('categories')
                ->where('id', $editId)
                ->whereIn('menu_id', array_column($this->ownedMenus(), 'id'))
                ->get()
                ->getRowArray();
            if ($existingCategory === null) {
                return $this->backWithMessage('That category could not be found.', 'error', 'cms/categories');
            }

            if ((int) $existingCategory['menu_id'] !== $menuId && $db->table('products')->where('category_id', $editId)->countAllResults() > 0) {
                return $this->backWithMessage('A category with products cannot be moved to another menu.', 'error', 'cms/categories');
            }

            $updated = $db->table('categories')->where('id', $editId)->update($values);
            if (!$updated) {
                return $this->backWithMessage('That category could not be found.', 'error', 'cms/categories');
            }
            return $this->backWithMessage('Category updated.', 'success', 'cms/categories');
        }

        $values['created_at'] = date('Y-m-d H:i:s');
        $db->table('categories')->insert($values);

        return $this->backWithMessage('Category added.', 'success', 'cms/categories');
    }

    public function deleteCategory($id)
    {
        if (!$this->ensureAuthenticated()) {
            return redirect()->to(site_url('/'));
        }

        $categoryId = filter_var($id, FILTER_VALIDATE_INT);
        $menuIds = array_column($this->ownedMenus(), 'id');
        if ($categoryId !== false && $categoryId !== null && $menuIds !== []) {
            $category = db_connect()->table('categories')->where('id', $categoryId)->whereIn('menu_id', $menuIds)->get()->getRowArray();
            if ($category !== null) {
                $productCount = db_connect()->table('products')->where('category_id', $categoryId)->countAllResults();
                if ($productCount > 0) {
                    session()->setFlashdata('cms_notice', 'Move or delete this category’s products before deleting the category.');
                    session()->setFlashdata('cms_notice_type', 'error');
                } else {
                    db_connect()->table('categories')->where('id', $categoryId)->delete();
                    session()->setFlashdata('cms_notice', 'Category deleted.');
                    session()->setFlashdata('cms_notice_type', 'success');
                }
            }
        }

        return redirect()->to(site_url('cms/categories'));
    }

    private function ensureAuthenticated(): bool
    {
        if (is_array(session()->get('auth_user'))) {
            return true;
        }

        session()->setFlashdata('auth_message', 'Please log in to open the admin dashboard.');
        return false;
    }

    private function ownedMenus(): array
    {
        $user = session()->get('auth_user');
        if (!is_array($user) || !isset($user['id'])) {
            return [];
        }

        return db_connect()->table('menus')
            ->select('id, menu_name, tag_line, menu_logo')
            ->where('userid', $user['id'])
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();
    }

    private function ownedMenu($menuId): ?array
    {
        if (!is_int($menuId) || $menuId < 1) {
            return null;
        }

        $user = session()->get('auth_user');
        if (!is_array($user) || !isset($user['id'])) {
            return null;
        }

        return db_connect()->table('menus')
            ->where('id', $menuId)
            ->where('userid', $user['id'])
            ->get()
            ->getRowArray();
    }

    private function render(string $page, array $data = [])
    {
        $pageTitles = [
            'dashboard' => 'Dashboard',
            'profile' => 'Profile',
            'menu-settings' => 'Menu Settings',
            'products' => 'Products',
            'categories' => 'Categories',
        ];
        $data['pageTitle'] = $pageTitles[$page] ?? 'Admin';
        $data['activePage'] = $page;
        $data['authUser'] = session()->get('auth_user');
        $data['notice'] = session()->getFlashdata('cms_notice');
        $data['noticeType'] = session()->getFlashdata('cms_notice_type');
        $data['content'] = view('cms/' . $page, $data);

        return view('cms/layout', $data);
    }

    private function postString(string $key): string
    {
        $value = $this->request->getPost($key);
        return is_string($value) ? trim($value) : '';
    }

    private function backWithMessage(string $message, string $type, string $path)
    {
        session()->setFlashdata('cms_notice', $message);
        session()->setFlashdata('cms_notice_type', $type);
        return redirect()->to(site_url($path));
    }
}