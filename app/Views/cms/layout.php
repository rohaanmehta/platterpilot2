<?php helper('form'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($pageTitle ?? 'Admin') ?> | PlatterPilot</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('public/assets/css/cms.css') ?>?v=<?= filemtime(FCPATH . 'public/assets/css/cms.css') ?>">
</head>

<body class="cms-page <?= ($activePage ?? '') === 'qr-codes' ? 'cms-qr-page' : '' ?>">
    <aside class="cms-sidebar">
        <a class="cms-brand" href="<?= site_url('cms') ?>">
            <span class="cms-brand-mark">P</span>
            <span>PlatterPilot<small>MENU MAKER</small></span>
        </a>
        <nav class="cms-nav" aria-label="Workspace navigation">
            <a class="<?= ($activePage ?? '') === 'dashboard' ? 'is-active' : '' ?>" href="<?= site_url('cms') ?>"><span aria-hidden="true">⌂</span>Dashboard</a>
            <p class="cms-nav-label cms-nav-section-title">MENU MAKER</p>
            <nav class="cms-nav" aria-label="Menu maker navigation">
                <a class="<?= ($activePage ?? '') === 'menu-settings' ? 'is-active' : '' ?>" href="<?= site_url('cms/menu-settings') ?>"><span aria-hidden="true">⚙</span>Menu Settings</a>
                <a class="<?= ($activePage ?? '') === 'categories' ? 'is-active' : '' ?>" href="<?= site_url('cms/categories') ?>"><span aria-hidden="true">▦</span>Categories</a>
                <a class="<?= ($activePage ?? '') === 'products' ? 'is-active' : '' ?>" href="<?= site_url('cms/products') ?>"><span aria-hidden="true">▤</span>Products</a>
                <a class="<?= ($activePage ?? '') === 'qr-codes' ? 'is-active' : '' ?>" href="<?= site_url('cms/qr-codes') ?>"><span aria-hidden="true">▦</span>QR Codes</a>
            </nav>
            <p class="cms-nav-label">WORKSPACE</p>

            <a class="<?= ($activePage ?? '') === 'kitchen' ? 'is-active' : '' ?>" href="<?= site_url('cms/kitchen') ?>"><span aria-hidden="true">♨</span>Kitchen</a>
            <a class="<?= ($activePage ?? '') === 'order-history' ? 'is-active' : '' ?>" href="<?= site_url('cms/order-history') ?>"><span aria-hidden="true">◷</span>Order History</a>
            <a class="<?= ($activePage ?? '') === 'reviews' ? 'is-active' : '' ?>" href="<?= site_url('cms/reviews') ?>"><span aria-hidden="true">★</span>Reviews</a>
        </nav>

        <div class="cms-sidebar-bottom">
            <!-- <div class="cms-sidebar-user"><span class="cms-avatar"><?= esc(mb_strtoupper(mb_substr($authUser['name'] ?? 'A', 0, 1, 'UTF-8'), 'UTF-8')) ?></span><span><strong><?= esc($authUser['name'] ?? 'Admin') ?></strong><small>Administrator</small></span></div> -->
            <form action="<?= site_url('logout') ?>" method="post">
                <?= csrf_field() ?>
                <button class="cms-logout" type="submit"><span aria-hidden="true">↪</span>Log out</button>
            </form>
        </div>
    </aside>

    <div class="cms-main">
        <header class="cms-topbar">
            <?php if (!empty($publicMenuUrl)) { ?>
                <a href="<?= esc($publicMenuUrl) ?>" target="_blank" rel="noopener noreferrer">View Menu <span aria-hidden="true">↗</span></a>
            <?php } ?>
            <span class="cms-topbar-user"><?= esc($authUser['email'] ?? '') ?></span>
        </header>
        <main class="cms-content">
            <?php if (!empty($notice)) { ?>
                <div class="cms-notice <?= esc($noticeType ?? 'success') ?>" role="status"><?= esc($notice) ?></div>
            <?php } ?>
            <?= $content ?? '' ?>
        </main>
    </div>
</body>

</html>