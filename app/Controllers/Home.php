<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index($id = null)
    {
        $menu = null;
        $bestsellers = [];
        $categories = [];
        $tableNo = filter_var($this->request->getGet('table_no'), FILTER_VALIDATE_INT);
        $tableNo = $tableNo !== false && $tableNo >= 0 ? $tableNo : 0;
        $waiterCooldownSeconds = 0;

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
                ->select('c.id AS category_id, c.menu_categories AS category_name, p.id AS product_id, p.product_name AS product_name, p.product_price AS product_price, p.product_image AS product_image, p.is_nonveg AS is_nonveg, p.product_description AS product_description')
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
                        'product_image' => $row['product_image'],
                        'is_nonveg' => $row['is_nonveg'],
                        'product_description' => $row['product_description']
                    ];
                }
            }

            $categories = array_values($categories);

            // echo '<pre>';print_r($categories); echo '</pre>';  exit;
        }

        $cart = $this->getCart((int) ($menu['id'] ?? 0));
        $recentOrders = $this->getRecentOrders((int) ($menu['id'] ?? 0));
        $waiterCooldowns = session()->get('waiter_call_cooldowns') ?? [];
        $waiterCooldownKey = (int) ($menu['id'] ?? 0) . ':' . $tableNo;
        $waiterCooldownSeconds = max(0, (int) ($waiterCooldowns[$waiterCooldownKey] ?? 0) - time());

        return view('welcome_message', [
            'menu' => $menu,
            'bestsellers' => $bestsellers,
            'categories' => $categories,
            'initialCart' => $cart,
            'recentOrders' => $recentOrders,
            'reviewMessage' => session()->getFlashdata('review_message'),
            'tableNo' => $tableNo,
            'waiterCooldownSeconds' => $waiterCooldownSeconds,
        ]);
    }

    public function callWaiter($menuId)
    {
        $menuId = filter_var($menuId, FILTER_VALIDATE_INT);
        $tableNo = filter_var($this->request->getPost('table_no'), FILTER_VALIDATE_INT);

        if ($menuId === false) {
            return redirect()->to(site_url('/'));
        }

        $menuExists = db_connect()->table('menus')
            ->select('id')
            ->where('id', $menuId)
            ->get()
            ->getRowArray();

        if ($menuExists === null) {
            return redirect()->to(site_url('/'));
        }

        $tableNo = $tableNo !== false && $tableNo >= 0 ? $tableNo : 0;
        $waiterCooldowns = session()->get('waiter_call_cooldowns') ?? [];
        $waiterCooldownKey = (int) $menuId . ':' . $tableNo;
        $retryAfter = max(0, (int) ($waiterCooldowns[$waiterCooldownKey] ?? 0) - time());
        if ($retryAfter > 0) {
            return $this->response->setStatusCode(429)->setJSON([
                'success' => false,
                'message' => 'Please wait before calling a waiter again.',
                'retryAfter' => $retryAfter,
                'csrfHash' => csrf_hash(),
            ]);
        }

        $waiterCooldowns[$waiterCooldownKey] = time() + 120;
        session()->set('waiter_call_cooldowns', $waiterCooldowns);

        $inserted = db_connect()->table('call_waiter')->insert([
            'menu_id' => (int) $menuId,
            'table_no' => $tableNo,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        if (!$inserted) {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => 'Could not send the waiter request. Please try again.',
                'csrfHash' => csrf_hash(),
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Someone will assist you shortly!',
            'retryAfter' => max(0, (int) ($waiterCooldowns[$waiterCooldownKey] ?? 0) - time()),
            'csrfHash' => csrf_hash(),
        ]);
    }

    private function getCart(int $menuId): array
    {
        $cart = session()->get('platterpilot_cart') ?? [];
        $menuCart = is_array($cart[$menuId] ?? null) ? $cart[$menuId] : [];

        if (($menuCart['expires_at'] ?? 0) < time()) {
            unset($cart[$menuId]);
            session()->set('platterpilot_cart', $cart);
            return [];
        }

        $items = is_array($menuCart['items'] ?? null) ? $menuCart['items'] : [];
        if ($items !== []) {
            $productIds = array_values(array_unique(array_map(static fn ($item) => (int) ($item['id'] ?? 0), $items)));
            $products = db_connect()->table('products')
                ->select('id, product_image')
                ->whereIn('id', $productIds)
                ->get()
                ->getResultArray();

            $imagesById = [];
            foreach ($products as $product) {
                $productImage = (string) ($product['product_image'] ?? '');
                $imagesById[(int) $product['id']] = $productImage === ''
                    ? ''
                    : (filter_var($productImage, FILTER_VALIDATE_URL) ? $productImage : base_url(ltrim($productImage, '/')));
            }

            foreach ($items as &$item) {
                $item['image'] = $imagesById[(int) ($item['id'] ?? 0)] ?? '';
            }
            unset($item);
        }

        return $items;
    }

    private function setCart(int $menuId, array $items): void
    {
        $cart = session()->get('platterpilot_cart') ?? [];
        $expiresAt = time() + 86400;
        $cart[$menuId] = [
            'expires_at' => $expiresAt,
            'items' => $items,
        ];
        session()->set('platterpilot_cart', $cart);
    }

    private function getRecentOrders(?int $menuId = null): array
    {
        $orders = session()->get('platterpilot_order_history') ?? [];
        if (!is_array($orders)) {
            $orders = [];
        }

        $now = time();
        $orders = array_values(array_filter($orders, static fn ($order) =>
            is_array($order) && (int) ($order['expires_at'] ?? 0) > $now
        ));
        session()->set('platterpilot_order_history', $orders);

        if ($menuId === null) {
            return $orders;
        }

        $menuOrders = array_values(array_filter($orders, static fn ($order) =>
            (int) ($order['menu_id'] ?? 0) === $menuId
        ));

        if ($menuOrders === []) {
            return [];
        }

        $statusRows = db_connect()->table('orders')
            ->select('id, order_status')
            ->where('menu_id', $menuId)
            ->whereIn('id', array_column($menuOrders, 'order_id'))
            ->get()
            ->getResultArray();
        $statusesById = [];
        foreach ($statusRows as $statusRow) {
            $statusesById[(int) $statusRow['id']] = (int) $statusRow['order_status'];
        }

        foreach ($menuOrders as &$order) {
            $order['order_status'] = $statusesById[(int) ($order['order_id'] ?? 0)] ?? (int) ($order['order_status'] ?? 0);
        }
        unset($order);

        return $menuOrders;
    }

    public function addCartItem($menuId)
    {
        $menuId = filter_var($menuId, FILTER_VALIDATE_INT);
        $productId = filter_var($this->request->getPost('product_id'), FILTER_VALIDATE_INT);
        $quantity = filter_var($this->request->getPost('quantity'), FILTER_VALIDATE_INT);

        if ($menuId === false || $productId === false || $quantity === false || $quantity < 1 || $quantity > 10) {
            return $this->response->setStatusCode(422)->setJSON(['success' => false, 'message' => 'Invalid cart item.']);
        }

        $product = db_connect()->table('products')
            ->select('id, product_name, product_price, product_image')
            ->where('id', $productId)
            ->where('menu_id', $menuId)
            ->get()
            ->getRowArray();

        if ($product === null) {
            return $this->response->setStatusCode(404)->setJSON(['success' => false, 'message' => 'Product not found.']);
        }

        $items = $this->getCart((int) $menuId);
        $found = false;
        foreach ($items as &$item) {
            if ((int) $item['id'] === (int) $product['id']) {
                $item['quantity'] = min(10, $item['quantity'] + $quantity);
                $productImage = (string) ($product['product_image'] ?? '');
                $item['image'] = $productImage === ''
                    ? ''
                    : (filter_var($productImage, FILTER_VALIDATE_URL) ? $productImage : base_url(ltrim($productImage, '/')));
                $found = true;
                break;
            }
        }
        unset($item);

        if (!$found) {
            $productImage = (string) ($product['product_image'] ?? '');
            $productImageUrl = $productImage === ''
                ? ''
                : (filter_var($productImage, FILTER_VALIDATE_URL) ? $productImage : base_url(ltrim($productImage, '/')));
            $items[] = [
                'id' => (int) $product['id'],
                'name' => (string) $product['product_name'],
                'price' => (float) $product['product_price'],
                'image' => $productImageUrl,
                'quantity' => $quantity,
                'is_takeaway' => 0,
            ];
        }

        $this->setCart((int) $menuId, $items);

        return $this->response->setJSON(['success' => true, 'items' => $items]);
    }

    public function updateCartItem($menuId)
    {
        $menuId = filter_var($menuId, FILTER_VALIDATE_INT);
        $productId = filter_var($this->request->getPost('product_id'), FILTER_VALIDATE_INT);
        $quantity = filter_var($this->request->getPost('quantity'), FILTER_VALIDATE_INT);
        $isTakeaway = $this->request->getPost('is_takeaway') === '1' ? 1 : 0;

        if ($menuId === false || $productId === false || $quantity === false || $quantity < 0 || $quantity > 10) {
            return $this->response->setStatusCode(422)->setJSON(['success' => false, 'message' => 'Invalid cart update.']);
        }

        $items = $this->getCart((int) $menuId);
        foreach ($items as $index => $item) {
            if ((int) $item['id'] === (int) $productId) {
                if ($quantity === 0) {
                    array_splice($items, $index, 1);
                } else {
                    $items[$index]['quantity'] = min(10, $quantity);
                    $items[$index]['is_takeaway'] = $isTakeaway;
                }
                break;
            }
        }
        $this->setCart((int) $menuId, $items);

        return $this->response->setJSON(['success' => true, 'items' => $items]);
    }

    public function placeOrder($menuId)
    {
        $menuId = filter_var($menuId, FILTER_VALIDATE_INT);
        $customerName = trim((string) $this->request->getPost('customer_name'));
        $customerNo = trim((string) $this->request->getPost('customer_no'));
        $items = $menuId !== false ? $this->getCart((int) $menuId) : [];

        if (
            $menuId === false
            || $customerName === ''
            || mb_strlen($customerName, 'UTF-8') > 50
            || preg_match('/[0-9]/', $customerName)
            || $customerNo === ''
            || !preg_match('/^[0-9]{10}$/', $customerNo)
        ) {
            return redirect()->back()->with('order_error', 'Enter a name up to 50 characters and a 10-digit phone number.');
        }
        if ($items === []) {
            return redirect()->back()->with('order_error', 'Your cart is empty.');
        }

        $db = db_connect();
        $db->transStart();
        $db->table('orders')->insert([
            'menu_id' => (int) $menuId,
            'customer_id' => $customerName,
            'customer_no' => $customerNo,
            'order_status' => 1,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        $orderId = $db->insertID();

        foreach ($items as $item) {
            $db->table('orders_sub')->insert([
                'order_id' => $orderId,
                'product_id' => (int) $item['id'],
                'qty' => (int) $item['quantity'],
                'price' => (float) $item['price'],
                'is_takeaway' => (int) ($item['is_takeaway'] ?? 0),
            ]);
        }

        $db->transComplete();
        if (!$db->transStatus()) {
            return redirect()->back()->with('order_error', 'Could not place your order. Please try again.');
        }

        $recentOrders = $this->getRecentOrders();
        $menu = $db->table('menus')
            ->select('menu_name')
            ->where('id', (int) $menuId)
            ->get()
            ->getRowArray();
        $recentOrders[] = [
            'order_id' => (int) $orderId,
            'menu_id' => (int) $menuId,
            'menu_name' => (string) ($menu['menu_name'] ?? 'Menu'),
            'created_at' => date('Y-m-d H:i:s'),
            'expires_at' => time() + 86400,
            'items' => array_map(static fn ($item) => [
                'name' => (string) ($item['name'] ?? 'Item'),
                'quantity' => (int) ($item['quantity'] ?? 0),
                'price' => (float) ($item['price'] ?? 0),
            ], $items),
            'total' => array_sum(array_map(
                static fn ($item) => (float) ($item['price'] ?? 0) * (int) ($item['quantity'] ?? 0),
                $items
            )),
        ];
        session()->set('platterpilot_order_history', $recentOrders);
        $this->setCart((int) $menuId, []);
        return redirect()->back()->with('order_success', 'Your order has been placed successfully.');
    }

    public function submitReview($menuId)
    {
        $menuId = filter_var($menuId, FILTER_VALIDATE_INT);
        $orderId = filter_var($this->request->getPost('order_id'), FILTER_VALIDATE_INT);
        $stars = filter_var($this->request->getPost('stars'), FILTER_VALIDATE_INT);
        $description = trim((string) $this->request->getPost('description'));

        if ($menuId === false || $menuId < 1 || $orderId === false || $orderId < 1 || $stars === false || $stars < 1 || $stars > 5) {
            return redirect()->back()->with('review_message', 'Choose a star rating from 1 to 5.');
        }

        if (mb_strlen($description, 'UTF-8') > 2000) {
            return redirect()->to(site_url((string) $menuId))->with('review_message', 'Your review must be 2,000 characters or fewer.');
        }

        $history = session()->get('platterpilot_order_history') ?? [];
        if (!is_array($history)) {
            $history = [];
        }

        $historyIndex = null;
        foreach ($history as $index => $order) {
            if (
                is_array($order)
                && (int) ($order['order_id'] ?? 0) === $orderId
                && (int) ($order['menu_id'] ?? 0) === $menuId
                && (int) ($order['expires_at'] ?? 0) > time()
            ) {
                $historyIndex = $index;
                break;
            }
        }

        if ($historyIndex === null || !empty($history[$historyIndex]['reviewed'])) {
            return redirect()->to(site_url((string) $menuId))->with('review_message', 'This order is not available for review.');
        }

        $db = db_connect();
        $order = $db->table('orders')
            ->select('order_status')
            ->where('id', $orderId)
            ->where('menu_id', $menuId)
            ->get()
            ->getRowArray();
        if ($order === null || (int) $order['order_status'] !== 4) {
            return redirect()->to(site_url((string) $menuId))->with('review_message', 'You can review an order after it is delivered.');
        }

        if ($stars <= 3) {
            $inserted = $db->table('reviews')->insert([
                'order_id' => $orderId,
                'stars' => $stars,
                'menu_id' => $menuId,
                'description' => $description === '' ? null : $description,
            ]);

            if (!$inserted) {
                return redirect()->to(site_url((string) $menuId))->with('review_message', 'Your review could not be saved. Please try again.');
            }

            $history[$historyIndex]['reviewed'] = true;
            session()->set('platterpilot_order_history', $history);

            return redirect()->to(site_url((string) $menuId))->with('review_message', 'Thank you. Your feedback has been recorded.');
        }

        $menu = $db->table('menus')
            ->select('google_review_url')
            ->where('id', $menuId)
            ->get()
            ->getRowArray();
        $googleReviewUrl = trim((string) ($menu['google_review_url'] ?? ''));
        $googleHost = strtolower((string) parse_url($googleReviewUrl, PHP_URL_HOST));
        $isGoogleHost = $googleHost === 'google.com'
            || str_ends_with($googleHost, '.google.com')
            || in_array($googleHost, ['g.page', 'maps.app.goo.gl'], true);
        if (
            filter_var($googleReviewUrl, FILTER_VALIDATE_URL) === false
            || strtolower((string) parse_url($googleReviewUrl, PHP_URL_SCHEME)) !== 'https'
            || !$isGoogleHost
        ) {
            return redirect()->to(site_url((string) $menuId))->with('review_message', 'This menu has not configured its Google review link yet.');
        }

        $history[$historyIndex]['reviewed'] = true;
        session()->set('platterpilot_order_history', $history);

        return redirect()->to($googleReviewUrl);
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
