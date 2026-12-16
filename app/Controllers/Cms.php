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
        $counts = [
            'menus' => count($menus),
            'categories' => 0,
            'products' => 0,
            'today_orders' => 0,
            'today_amount' => 0,
            'week_orders' => 0,
            'week_amount' => 0,
            'month_orders' => 0,
            'month_amount' => 0,
        ];

        if ($menuIds !== []) {
            $db = db_connect();
            $counts['categories'] = $db->table('categories')->whereIn('menu_id', $menuIds)->countAllResults();
            $counts['products'] = $db->table('products')->whereIn('menu_id', $menuIds)->countAllResults();

            $todayStart = date('Y-m-d 00:00:00');
            $tomorrowStart = date('Y-m-d 00:00:00', strtotime('+1 day'));
            $weekStart = date('Y-m-d 00:00:00', strtotime('monday this week'));
            $monthStart = date('Y-m-01 00:00:00');
            $nextMonthStart = date('Y-m-01 00:00:00', strtotime('first day of next month'));
            $periods = [
                'today' => [$todayStart, $tomorrowStart],
                'week' => [$weekStart, $tomorrowStart],
                'month' => [$monthStart, $nextMonthStart],
            ];

            foreach ($periods as $period => [$start, $end]) {
                $counts[$period . '_orders'] = $db->table('orders')
                    ->whereIn('menu_id', $menuIds)
                    ->where('order_status', '4')
                    ->where('created_at >=', $start)
                    ->where('created_at <', $end)
                    ->countAllResults();

                $periodAmount = $db->table('orders_sub os')
                    ->select('COALESCE(SUM(p.product_price), 0) AS total_amount', false)
                    ->join('orders o', 'o.id = os.order_id')
                    ->join('products p', 'p.id = os.product_id')
                    ->whereIn('o.menu_id', $menuIds)
                    ->where('o.created_at >=', $start)
                    ->where('o.created_at <', $end)
                    ->get()
                    ->getRowArray();
                $counts[$period . '_amount'] = (float) ($periodAmount['total_amount'] ?? 0);
            }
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

    public function qrCodes()
    {
        if (!$this->ensureAuthenticated()) {
            return redirect()->to(site_url('/'));
        }

        $menu = $this->ownedMenus()[0] ?? null;

        return $this->render('qr-codes', [
            'menu' => $menu,
            'menuUrl' => $menu === null ? '' : site_url((string) $menu['id']),
        ]);
    }

    public function kitchen()
    {
        if (!$this->ensureAuthenticated()) {
            return redirect()->to(site_url('/'));
        }

        $menu = $this->ownedMenus()[0] ?? null;
        $kitchenData = $this->loadKitchenData($menu['id'] ?? null);

        return $this->render('kitchen', [
            'menu' => $menu,
            'orders' => $kitchenData['orders'],
            'waiterCalls' => $kitchenData['waiterCalls'],
            'orderCounts' => $kitchenData['orderCounts'],
        ]);
    }

    public function kitchenUpdates()
    {
        if (!$this->ensureAuthenticated()) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Authentication required.']);
        }

        $menu = $this->ownedMenus()[0] ?? null;
        $kitchenData = $this->loadKitchenData($menu['id'] ?? null);
        $afterId = filter_var($this->request->getGet('after_id'), FILTER_VALIDATE_INT);
        $afterId = $afterId !== false && $afterId >= 0 ? $afterId : 0;
        $newOrderIds = [];

        if ($menu !== null) {
            $newOrderIds = array_column(db_connect()->table('orders')
                ->select('id')
                ->where('menu_id', $menu['id'])
                ->where('id >', $afterId)
                ->orderBy('id', 'ASC')
                ->get()
                ->getResultArray(), 'id');
        }
        $version = hash('sha256', serialize([$menu['id'] ?? null, $kitchenData]));

        return $this->response->setJSON([
            'version' => $version,
            'latestOrderId' => (int) ($kitchenData['orderCounts']['latest_order_id'] ?? 0),
            'pendingOrders' => (int) ($kitchenData['orderCounts']['pending_orders'] ?? 0),
            'completedOrders' => (int) ($kitchenData['orderCounts']['completed_orders'] ?? 0),
            'newOrderIds' => $newOrderIds,
            'html' => view('cms/kitchen-live-data', [
                'menu' => $menu,
                'orders' => $kitchenData['orders'],
                'waiterCalls' => $kitchenData['waiterCalls'],
                'orderCounts' => $kitchenData['orderCounts'],
            ]),
        ]);
    }

    private function loadKitchenData($menuId): array
    {
        $orders = [];
        $waiterCalls = [];
        $orderCounts = [];
        if ($menuId !== null) {
            $db = db_connect();
            $timezone = new \DateTimeZone(config('App')->appTimezone);
            $today = new \DateTimeImmutable('today', $timezone);
            $todayStart = $today->format('Y-m-d H:i:s');
            $tomorrowStart = $today->modify('+1 day')->format('Y-m-d H:i:s');

            $orderCounts = $db->table('orders')
                ->select("COUNT(*) AS total_orders, MAX(id) AS latest_order_id, SUM(CASE WHEN order_status = '1' THEN 1 ELSE 0 END) AS pending_orders, SUM(CASE WHEN order_status = '4' THEN 1 ELSE 0 END) AS completed_orders, SUM(CASE WHEN order_status = '3' THEN 1 ELSE 0 END) AS rejected_orders", false)
                ->where('menu_id', $menuId)
                ->where('created_at >=', $todayStart)
                ->where('created_at <', $tomorrowStart)
                ->get()
                ->getRowArray() ?? [];

            $orders = $db->table('orders')
                ->where('menu_id', $menuId)
                ->where('created_at >=', $todayStart)
                ->where('created_at <', $tomorrowStart)
                ->orderBy('created_at', 'DESC')
                ->orderBy('id', 'DESC')
                ->limit(50)
                ->get()
                ->getResultArray();

            $waiterCalls = $db->table('call_waiter')
                ->select('table_no, created_at')
                ->where('menu_id', $menuId)
                ->where('created_at >=', $todayStart)
                ->where('created_at <', $tomorrowStart)
                ->orderBy('created_at', 'DESC')
                ->limit(50)
                ->get()
                ->getResultArray();

            if ($orders !== []) {
                $orderIds = array_column($orders, 'id');
                $items = $db->table('orders_sub os')
                    ->select('os.order_id, os.qty, os.price, p.id AS product_id, p.product_name,os.is_takeaway')
                    ->join('products p', 'p.id = os.product_id')
                    ->whereIn('os.order_id', $orderIds)
                    ->orderBy('os.order_id', 'ASC')
                    ->orderBy('p.product_name', 'ASC')
                    ->get()
                    ->getResultArray();

                $itemsByOrder = [];
                foreach ($items as $item) {
                    $itemsByOrder[$item['order_id']][] = $item;
                }

                foreach ($orders as &$order) {
                    $order['items'] = $itemsByOrder[$order['id']] ?? [];
                    $order['total_amount'] = array_sum(array_map(
                        static fn ($item) => (int) ($item['qty'] ?? 0) * (float) ($item['price'] ?? 0),
                        $order['items']
                    ));
                }
                unset($order);
            }
        }

        return [
            'orders' => $orders,
            'waiterCalls' => $waiterCalls,
            'orderCounts' => $orderCounts,
        ];
    }

    public function orderHistory()
    {
        if (!$this->ensureAuthenticated()) {
            return redirect()->to(site_url('/'));
        }

        $menuIds = array_column($this->ownedMenus(), 'id');
        $timezone = new \DateTimeZone(config('App')->appTimezone);
        $today = new \DateTimeImmutable('today', $timezone);
        $range = $this->request->getGet('range');
        $range = is_string($range) && in_array($range, ['today', 'week', 'month', 'year', 'custom'], true) ? $range : 'today';
        $startInput = $this->request->getGet('start_date');
        $endInput = $this->request->getGet('end_date');
        $statusFilter = $this->request->getGet('status');
        $startInput = is_string($startInput) ? $startInput : '';
        $endInput = is_string($endInput) ? $endInput : '';
        $statusFilter = is_string($statusFilter) && in_array($statusFilter, ['all', '1', '2', '3', '4'], true) ? $statusFilter : 'all';
        $rangeStart = $today;
        $rangeEnd = $today->modify('+1 day');
        $rangeLabel = 'Today';
        $filterError = '';

        if ($range === 'week') {
            $rangeStart = $today->modify('monday this week');
            $rangeLabel = 'This week';
        } elseif ($range === 'month') {
            $rangeStart = $today->modify('first day of this month');
            $rangeLabel = 'This month';
        } elseif ($range === 'year') {
            $rangeStart = $today->setDate((int) $today->format('Y'), 1, 1);
            $rangeLabel = 'This year';
        } elseif ($range === 'custom') {
            $customStart = \DateTimeImmutable::createFromFormat('!Y-m-d', $startInput, $timezone);
            $customEnd = \DateTimeImmutable::createFromFormat('!Y-m-d', $endInput, $timezone);
            $validCustomRange = $customStart !== false
                && $customEnd !== false
                && $customStart->format('Y-m-d') === $startInput
                && $customEnd->format('Y-m-d') === $endInput
                && $customStart <= $customEnd;

            if ($validCustomRange) {
                $rangeStart = $customStart;
                $rangeEnd = $customEnd->modify('+1 day');
                $rangeLabel = $customStart->format('M j, Y') . ' to ' . $customEnd->format('M j, Y');
            } else {
                $filterError = 'Enter a valid custom date range. Showing today until the dates are corrected.';
            }
        }

        $orders = [];
        $salesTotal = 0.0;
        if ($menuIds !== []) {
            $db = db_connect();
            $ordersQuery = $db->table('orders')
                ->select('id, menu_id, customer_id, order_status, created_at')
                ->whereIn('menu_id', $menuIds);

            if ($statusFilter === 'all') {
                $ordersQuery->whereIn('order_status', ['1', '2', '3', '4']);
            } else {
                $ordersQuery->where('order_status', $statusFilter);
            }

            $orders = $ordersQuery
                ->where('created_at >=', $rangeStart->format('Y-m-d H:i:s'))
                ->where('created_at <', $rangeEnd->format('Y-m-d H:i:s'))
                ->orderBy('created_at', 'DESC')
                ->orderBy('id', 'DESC')
                ->get()
                ->getResultArray();

            if ($orders !== []) {
                $items = $db->table('orders_sub os')
                    ->select('os.order_id, os.qty, os.price, p.product_name')
                    ->join('products p', 'p.id = os.product_id')
                    ->whereIn('os.order_id', array_column($orders, 'id'))
                    ->orderBy('os.order_id', 'ASC')
                    ->orderBy('p.product_name', 'ASC')
                    ->get()
                    ->getResultArray();

                $itemsByOrder = [];
                foreach ($items as $item) {
                    $itemsByOrder[$item['order_id']][] = $item;
                }

                foreach ($orders as &$order) {
                    $order['items'] = $itemsByOrder[$order['id']] ?? [];
                    $order['total_amount'] = array_sum(array_map(
                        static fn ($item) => (int) ($item['qty'] ?? 0) * (float) ($item['price'] ?? 0),
                        $order['items']
                    ));
                    $salesTotal += $order['total_amount'];
                }
                unset($order);
            }
        }

        return $this->render('order-history', [
            'orders' => $orders,
            'salesTotal' => $salesTotal,
            'range' => $range,
            'rangeLabel' => $rangeLabel,
            'startDate' => $startInput,
            'endDate' => $endInput,
            'statusFilter' => $statusFilter,
            'filterError' => $filterError,
        ]);
    }

    public function reviews()
    {
        if (!$this->ensureAuthenticated()) {
            return redirect()->to(site_url('/'));
        }

        $menuIds = array_column($this->ownedMenus(), 'id');
        $timezone = new \DateTimeZone(config('App')->appTimezone);
        $now = new \DateTimeImmutable('now', $timezone);
        $today = $now->setTime(0, 0);
        $range = $this->request->getGet('range');
        $range = is_string($range) && in_array($range, ['last-year', 'today', 'week', 'month', 'year', 'custom'], true) ? $range : 'last-year';
        $startInput = $this->request->getGet('start_date');
        $endInput = $this->request->getGet('end_date');
        $startInput = is_string($startInput) ? $startInput : '';
        $endInput = is_string($endInput) ? $endInput : '';
        $rangeStart = $now->modify('-1 year');
        $rangeEnd = $now->modify('+1 second');
        $rangeLabel = 'Last 1 year';
        $filterError = '';

        if ($range === 'today') {
            $rangeStart = $today;
            $rangeEnd = $today->modify('+1 day');
            $rangeLabel = 'Today';
        } elseif ($range === 'week') {
            $rangeStart = $today->modify('monday this week');
            $rangeEnd = $today->modify('+1 day');
            $rangeLabel = 'This week';
        } elseif ($range === 'month') {
            $rangeStart = $today->modify('first day of this month');
            $rangeEnd = $today->modify('+1 day');
            $rangeLabel = 'This month';
        } elseif ($range === 'year') {
            $rangeStart = $today->setDate((int) $today->format('Y'), 1, 1);
            $rangeEnd = $today->modify('+1 day');
            $rangeLabel = 'This year';
        } elseif ($range === 'custom') {
            $customStart = \DateTimeImmutable::createFromFormat('!Y-m-d', $startInput, $timezone);
            $customEnd = \DateTimeImmutable::createFromFormat('!Y-m-d', $endInput, $timezone);
            $validCustomRange = $customStart !== false
                && $customEnd !== false
                && $customStart->format('Y-m-d') === $startInput
                && $customEnd->format('Y-m-d') === $endInput
                && $customStart <= $customEnd;

            if ($validCustomRange) {
                $rangeStart = $customStart;
                $rangeEnd = $customEnd->modify('+1 day');
                $rangeLabel = $customStart->format('M j, Y') . ' to ' . $customEnd->format('M j, Y');
            } else {
                $filterError = 'Enter a valid custom date range. Showing reviews from the last year until the dates are corrected.';
            }
        }

        $reviews = [];

        if ($menuIds !== []) {
            $reviews = db_connect()->table('reviews r')
                ->select('r.order_id, r.stars, r.description, o.created_at')
                ->join('orders o', 'o.id = r.order_id', 'left')
                ->whereIn('r.menu_id', $menuIds)
                ->where('o.created_at >=', $rangeStart->format('Y-m-d H:i:s'))
                ->where('o.created_at <', $rangeEnd->format('Y-m-d H:i:s'))
                ->orderBy('o.created_at', 'DESC')
                ->orderBy('r.order_id', 'DESC')
                ->get()
                ->getResultArray();

            if ($reviews !== []) {
                $db = db_connect();
                $items = $db->table('orders_sub os')
                    ->select('os.order_id, os.qty, os.price, p.product_name')
                    ->join('products p', 'p.id = os.product_id')
                    ->whereIn('os.order_id', array_column($reviews, 'order_id'))
                    ->orderBy('os.order_id', 'ASC')
                    ->orderBy('p.product_name', 'ASC')
                    ->get()
                    ->getResultArray();

                $itemsByOrder = [];
                foreach ($items as $item) {
                    $itemsByOrder[$item['order_id']][] = $item;
                }

                foreach ($reviews as &$review) {
                    $review['items'] = $itemsByOrder[$review['order_id']] ?? [];
                }
                unset($review);
            }
        }

        return $this->render('reviews', [
            'reviews' => $reviews,
            'range' => $range,
            'rangeLabel' => $rangeLabel,
            'startDate' => $startInput,
            'endDate' => $endInput,
            'filterError' => $filterError,
        ]);
    }

    public function updateKitchenOrder($id)
    {
        if (!$this->ensureAuthenticated()) {
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(401)->setJSON([
                    'success' => false,
                    'message' => 'Your session has expired. Please sign in again.',
                ]);
            }

            return redirect()->to(site_url('/'));
        }

        $menu = $this->ownedMenus()[0] ?? null;
        $orderId = filter_var($id, FILTER_VALIDATE_INT);
        $status = $this->postString('status');
        if ($menu === null || $orderId === false || !in_array($status, ['2', '3', '4'], true)) {
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(422)->setJSON([
                    'success' => false,
                    'message' => 'Invalid order action.',
                ]);
            }

            return $this->backWithMessage('Invalid order action.', 'error', 'cms/kitchen');
        }

        $db = db_connect();
        $requiredStatus = $status === '4' ? '2' : '1';
        $pendingOrder = $db->table('orders')
            ->select('id')
            ->where('id', $orderId)
            ->where('menu_id', $menu['id'])
            ->where('order_status', $requiredStatus)
            ->get()
            ->getRowArray();

        if ($pendingOrder === null) {
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(409)->setJSON([
                    'success' => false,
                    'message' => 'Order not found or already handled.',
                ]);
            }

            return $this->backWithMessage('Order not found or already handled.', 'error', 'cms/kitchen');
        }

        $db->table('orders')
            ->where('id', $orderId)
            ->where('menu_id', $menu['id'])
            ->where('order_status', $requiredStatus)
            ->update([
                'order_status' => $status,
            ]);

        $statusLabel = match ($status) {
            '2' => 'confirmed',
            '3' => 'rejected',
            '4' => 'delivered',
        };
        $message = 'Order ' . $statusLabel . ' !';

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'success' => true,
                'message' => $message,
            ]);
        }

        return $this->backWithMessage($message, 'success', 'cms/kitchen');
    }

    public function saveCallToWaiter()
    {
        if (!$this->ensureAuthenticated()) {
            return redirect()->to(site_url('/'));
        }

        $menu = $this->ownedMenus()[0] ?? null;
        $callToWaiter = $this->request->getPost('call_to_waiter');
        if ($menu === null || !in_array($callToWaiter, ['0', '1'], true)) {
            return $this->backWithMessage('Choose whether Call to Waiter is enabled.', 'error', 'cms/qr-codes');
        }

        db_connect()->table('menus')
            ->where('id', $menu['id'])
            ->where('userid', session()->get('auth_user')['id'])
            ->update([
                'call_to_waiter' => (int) $callToWaiter,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

        return $this->backWithMessage('Call to Waiter setting saved.', 'success', 'cms/qr-codes');
    }

    public function menuSettings()
    {
        if (!$this->ensureAuthenticated()) {
            return redirect()->to(site_url('/'));
        }

        $menus = $this->ownedMenus();
        $selectedMenu = $menus[0] ?? null;

        return $this->render('menu-settings', [
            'menus' => $menus,
            'selectedMenu' => $selectedMenu,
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
        $menuCurrency = $this->postString('menu_currency');
        $googleReviewUrl = $this->postString('google_review_url');
        $isPureVeg = $this->request->getPost('is_pure_veg');
        $user = session()->get('auth_user');
        $existingMenu = $this->ownedMenus()[0] ?? null;

        if (
            ($existingMenu !== null && ($menuId === false || (int) $existingMenu['id'] !== $menuId))
            || ($existingMenu === null && $menuId !== false && $menuId !== null)
        ) {
            return $this->backWithMessage('This account can manage only its own menu.', 'error', 'cms/menu-settings');
        }

        if ($menuName === '' || mb_strlen($menuName, 'UTF-8') > 100 || mb_strlen($tagLine, 'UTF-8') > 255) {
            return $this->backWithMessage('Enter a menu name up to 100 characters and a tagline up to 255 characters.', 'error', 'cms/menu-settings');
        }

        if ($menuCurrency !== 'INR') {
            return $this->backWithMessage('INR is the only available currency.', 'error', 'cms/menu-settings');
        }

        $googleReviewHost = strtolower((string) parse_url($googleReviewUrl, PHP_URL_HOST));
        $isGoogleReviewHost = $googleReviewHost === 'google.com'
            || str_ends_with($googleReviewHost, '.google.com')
            || in_array($googleReviewHost, ['g.page', 'maps.app.goo.gl'], true);
        if (
            ($googleReviewUrl !== '' && (strlen($googleReviewUrl) > 2048
                || filter_var($googleReviewUrl, FILTER_VALIDATE_URL) === false
                || strtolower((string) parse_url($googleReviewUrl, PHP_URL_SCHEME)) !== 'https'
                || !$isGoogleReviewHost))
        ) {
            return $this->backWithMessage('Enter a valid HTTPS Google review link.', 'error', 'cms/menu-settings');
        }

        if (!in_array($isPureVeg, ['0', '1'], true)) {
            return $this->backWithMessage('Choose whether this menu is pure vegetarian.', 'error', 'cms/menu-settings');
        }

        $menuLogo = $existingMenu['menu_logo'] ?? '';
        $logoFile = $this->request->getFile('menu_logo_file');
        $uploadedNewLogo = false;

        if ($logoFile !== null && $logoFile->getError() !== UPLOAD_ERR_NO_FILE) {
            $allowedMimeTypes = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp',
            ];
            $mimeType = $logoFile->getMimeType();

            if (!$logoFile->isValid() || $logoFile->hasMoved() || !isset($allowedMimeTypes[$mimeType]) || $logoFile->getSize() > 2 * 1024 * 1024) {
                return $this->backWithMessage('Choose a valid JPEG, PNG, or WebP image up to 2 MB.', 'error', 'cms/menu-settings');
            }

            $uploadDirectory = FCPATH . 'public' . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'menu-logos';
            if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true) && !is_dir($uploadDirectory)) {
                return $this->backWithMessage('The logo upload directory could not be created.', 'error', 'cms/menu-settings');
            }

            $imageBaseName = pathinfo($logoFile->getName(), PATHINFO_FILENAME);
            $imageBaseName = trim((string) preg_replace('/[^A-Za-z0-9_-]+/', '-', $imageBaseName), '-_');
            $imageBaseName = $imageBaseName !== '' ? $imageBaseName : 'menu-logo';
            $fileName = $imageBaseName . date('YmdHisv') . '-' . bin2hex(random_bytes(8)) . '.' . $allowedMimeTypes[$mimeType];
            try {
                $logoFile->move($uploadDirectory, $fileName);
            } catch (\Throwable $exception) {
                log_message('error', 'Menu logo upload failed: {message}', ['message' => $exception->getMessage()]);
                return $this->backWithMessage('The logo could not be uploaded. Please try again.', 'error', 'cms/menu-settings');
            }

            $menuLogo = 'public/uploads/menu-logos/' . $fileName;
            $uploadedNewLogo = true;
        }

        $values = [
            'menu_name' => $menuName,
            'tag_line' => $tagLine,
            'menu_logo' => $menuLogo,
            'google_review_url' => $googleReviewUrl === '' ? null : $googleReviewUrl,
            'menu_currency' => $menuCurrency,
            'is_pure_veg' => (int) $isPureVeg,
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
                'bestseller_active' => 0,
                'call_to_waiter' => 0,
                'banner_active' => 0,
                'banner_desc_1' => null,
                'banner_desc_2' => null,
                'banner_desc_3' => null,
                'banner_desc_4' => null,
                'banner_img' => null,
                'created_at' => date('Y-m-d H:i:s'),
            ];
            $db->table('menus')->insert($values);
        }

        if ($uploadedNewLogo && !empty($existingMenu['menu_logo']) && str_starts_with($existingMenu['menu_logo'], 'public/uploads/menu-logos/')) {
            $oldLogoPath = FCPATH . 'public' . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'menu-logos' . DIRECTORY_SEPARATOR . basename($existingMenu['menu_logo']);
            if (is_file($oldLogoPath)) {
                unlink($oldLogoPath);
            }
        }

        return $this->backWithMessage('Menu settings saved.', 'success', 'cms/menu-settings');
    }

    public function saveBestsellerSettings()
    {
        if (!$this->ensureAuthenticated()) {
            return redirect()->to(site_url('/'));
        }

        $menu = $this->ownedMenus()[0] ?? null;
        $active = $this->request->getPost('bestseller_active');
        if ($menu === null || !in_array($active, ['0', '1'], true)) {
            return $this->backWithMessage('Choose whether the Best Seller section is visible.', 'error', 'cms/menu-settings');
        }

        db_connect()->table('menus')
            ->where('id', $menu['id'])
            ->where('userid', session()->get('auth_user')['id'])
            ->update([
                'bestseller_active' => (int) $active,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

        return $this->backWithMessage('Best Seller visibility saved.', 'success', 'cms/menu-settings');
    }

    public function saveBannerSettings()
    {
        if (!$this->ensureAuthenticated()) {
            return redirect()->to(site_url('/'));
        }

        $menu = $this->ownedMenus()[0] ?? null;
        $bannerActive = $this->request->getPost('banner_active');
        if ($menu === null || !in_array($bannerActive, ['0', '1'], true)) {
            return $this->backWithMessage('Choose whether the banner is visible.', 'error', 'cms/menu-settings');
        }

        $bannerDescriptions = [];
        for ($index = 1; $index <= 4; $index++) {
            $description = $this->postString('banner_desc_' . $index);
            if (strlen($description) > 60000) {
                return $this->backWithMessage('Each banner description must be shorter than 60,000 bytes.', 'error', 'cms/menu-settings');
            }
            $bannerDescriptions['banner_desc_' . $index] = $description === '' ? null : $description;
        }

        $bannerImage = $menu['banner_img'] ?? null;
        $bannerImageFile = $this->request->getFile('banner_image_file');
        $uploadedNewBanner = false;
        if ($bannerImageFile !== null && $bannerImageFile->getError() !== UPLOAD_ERR_NO_FILE) {
            $allowedMimeTypes = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp',
            ];
            $mimeType = $bannerImageFile->getMimeType();

            if (!$bannerImageFile->isValid() || $bannerImageFile->hasMoved() || !isset($allowedMimeTypes[$mimeType]) || $bannerImageFile->getSize() > 5 * 1024 * 1024) {
                return $this->backWithMessage('Choose a valid JPEG, PNG, or WebP banner image up to 5 MB.', 'error', 'cms/menu-settings');
            }

            $uploadDirectory = FCPATH . 'public' . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'menu-banners';
            if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true) && !is_dir($uploadDirectory)) {
                return $this->backWithMessage('The banner upload directory could not be created.', 'error', 'cms/menu-settings');
            }

            $imageBaseName = pathinfo($bannerImageFile->getName(), PATHINFO_FILENAME);
            $imageBaseName = trim((string) preg_replace('/[^A-Za-z0-9_-]+/', '-', $imageBaseName), '-_');
            $imageBaseName = $imageBaseName !== '' ? substr($imageBaseName, 0, 100) : 'menu-banner';
            $fileName = $imageBaseName . date('YmdHisv') . '-' . bin2hex(random_bytes(8)) . '.' . $allowedMimeTypes[$mimeType];

            try {
                $bannerImageFile->move($uploadDirectory, $fileName);
            } catch (\Throwable $exception) {
                log_message('error', 'Menu banner upload failed: {message}', ['message' => $exception->getMessage()]);
                return $this->backWithMessage('The banner image could not be uploaded. Please try again.', 'error', 'cms/menu-settings');
            }

            $bannerImage = 'public/uploads/menu-banners/' . $fileName;
            $uploadedNewBanner = true;
        }

        db_connect()->table('menus')
            ->where('id', $menu['id'])
            ->where('userid', session()->get('auth_user')['id'])
            ->update($bannerDescriptions + [
                'banner_active' => (int) $bannerActive,
                'banner_img' => $bannerImage,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

        if ($uploadedNewBanner && !empty($menu['banner_img']) && str_starts_with($menu['banner_img'], 'public/uploads/menu-banners/')) {
            $oldBannerPath = FCPATH . 'public' . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'menu-banners' . DIRECTORY_SEPARATOR . basename($menu['banner_img']);
            if (is_file($oldBannerPath)) {
                unlink($oldBannerPath);
            }
        }

        return $this->backWithMessage('Banner settings saved.', 'success', 'cms/menu-settings');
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
                ->select('p.id, p.menu_id, p.category_id, p.product_name, p.product_image, p.product_description, p.product_price, p.is_nonveg, p.best_seller, p.is_visible, c.menu_categories AS category_name, m.menu_name')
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
        $menuIds = array_column($this->ownedMenus(), 'id');
        $menuId = isset($menuIds[0]) ? (int) $menuIds[0] : null;
        $categoryId = filter_var($this->request->getPost('category_id'), FILTER_VALIDATE_INT);
        $editId = filter_var($this->request->getPost('id'), FILTER_VALIDATE_INT);
        $visibility = $this->request->getPost('is_visible');
        $mealType = $this->request->getPost('meal_type');

        if (
            $name === ''
            || mb_strlen($name, 'UTF-8') > 150
            || !is_numeric($price)
            || (float) $price < 0
            || !in_array($visibility, ['0', '1'], true)
            || !in_array($mealType, ['0', '1', '2'], true)
        ) {
            return $this->backWithMessage('Enter a product name, valid price, visibility, and meal type.', 'error', 'cms/products');
        }

        $menu = $menuId !== null ? $this->ownedMenu($menuId) : null;
        $category = $menuId !== null && $categoryId !== false && $categoryId !== null
            ? $db->table('categories')->where('id', $categoryId)->where('menu_id', $menuId)->get()->getRowArray()
            : null;

        if ($menu === null || $category === null) {
            return $this->backWithMessage('Your menu must have a valid category before you can save a product.', 'error', 'cms/products');
        }

        $existingProduct = null;
        if ($editId !== false && $editId !== null) {
            $existingProduct = $db->table('products')
                ->where('id', $editId)
                ->whereIn('menu_id', $menuIds)
                ->get()
                ->getRowArray();
            if ($existingProduct === null) {
                return $this->backWithMessage('That product could not be found.', 'error', 'cms/products');
            }
        }

        $productImage = $existingProduct['product_image'] ?? '';
        $uploadedNewImage = false;
        $imageFile = $this->request->getFile('product_image_file');
        if ($imageFile !== null && $imageFile->getError() !== UPLOAD_ERR_NO_FILE) {
            $allowedMimeTypes = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp',
            ];
            $mimeType = $imageFile->getMimeType();

            if (!$imageFile->isValid() || $imageFile->hasMoved() || !isset($allowedMimeTypes[$mimeType]) || $imageFile->getSize() > 2 * 1024 * 1024) {
                return $this->backWithMessage('Choose a valid JPEG, PNG, or WebP image up to 2 MB.', 'error', 'cms/products');
            }

            $uploadDirectory = FCPATH . 'public' . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'product-images';
            if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true) && !is_dir($uploadDirectory)) {
                return $this->backWithMessage('The product image upload directory could not be created.', 'error', 'cms/products');
            }

            $imageBaseName = pathinfo($imageFile->getName(), PATHINFO_FILENAME);
            $imageBaseName = trim((string) preg_replace('/[^A-Za-z0-9_-]+/', '-', $imageBaseName), '-_');
            $imageBaseName = $imageBaseName !== '' ? substr($imageBaseName, 0, 100) : 'product-image';
            $fileName = $imageBaseName . date('YmdHisv') . '-' . bin2hex(random_bytes(8)) . '.' . $allowedMimeTypes[$mimeType];

            try {
                $imageFile->move($uploadDirectory, $fileName);
            } catch (\Throwable $exception) {
                log_message('error', 'Product image upload failed: {message}', ['message' => $exception->getMessage()]);
                return $this->backWithMessage('The product image could not be uploaded. Please try again.', 'error', 'cms/products');
            }

            $productImage = 'public/uploads/product-images/' . $fileName;
            $uploadedNewImage = true;
        }

        $values = [
            'menu_id' => $menuId,
            'category_id' => $categoryId,
            'product_name' => $name,
            'product_image' => $productImage,
            'product_description' => $description,
            'product_price' => $price,
            'is_nonveg' => (int) $mealType,
            'best_seller' => $this->request->getPost('best_seller') === '1' ? 1 : 0,
            'is_visible' => (int) $visibility,
        ];

        if ($editId !== false && $editId !== null) {
            $db->table('products')->where('id', $editId)->update($values);

            if ($uploadedNewImage && !empty($existingProduct['product_image']) && str_starts_with($existingProduct['product_image'], 'public/uploads/product-images/')) {
                $oldImagePath = FCPATH . 'public' . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'product-images' . DIRECTORY_SEPARATOR . basename($existingProduct['product_image']);
                if (is_file($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            return $this->backWithMessage('Product updated.', 'success', 'cms/products');
        }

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
                ->select('c.id, c.menu_id, c.menu_categories, c.category_visibility, c.created_at, m.menu_name, COUNT(p.id) AS product_count')
                ->join('menus m', 'm.id = c.menu_id')
                ->join('products p', 'p.category_id = c.id', 'left')
                ->whereIn('c.menu_id', $menuIds)
                ->groupBy('c.id, c.menu_id, c.menu_categories, c.category_visibility, c.created_at, m.menu_name')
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
        $menus = $this->ownedMenus();
        $menuId = isset($menus[0]) ? (int) $menus[0]['id'] : null;
        $visibility = $this->request->getPost('category_visibility');
        $editId = filter_var($this->request->getPost('id'), FILTER_VALIDATE_INT);

        if ($name === '' || mb_strlen($name, 'UTF-8') > 100 || $menuId === null || !in_array($visibility, ['0', '1'], true)) {
            return $this->backWithMessage('Enter a category name and choose whether it is visible.', 'error', 'cms/categories');
        }

        $values = [
            'menu_id' => $menuId,
            'menu_categories' => $name,
            'category_visibility' => (int) $visibility,
            'updated_at' => date('Y-m-d H:i:s'),
        ];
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
            ->select('id, menu_name, tag_line, menu_logo, google_review_url, menu_currency, is_pure_veg, bestseller_active, banner_active, banner_desc_1, banner_desc_2, banner_desc_3, banner_desc_4, banner_img, call_to_waiter')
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
            'qr-codes' => 'QR Codes',
            'kitchen' => 'Kitchen',
            'order-history' => 'Order History',
            'reviews' => 'Reviews',
            'menu-settings' => 'Menu Settings',
            'products' => 'Products',
            'categories' => 'Categories',
        ];
        $data['pageTitle'] = $pageTitles[$page] ?? 'Admin';
        $data['activePage'] = $page;
        $data['authUser'] = session()->get('auth_user');
        $menus = $this->ownedMenus();
        $data['publicMenuUrl'] = isset($menus[0]) ? site_url((string) $menus[0]['id']) : null;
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