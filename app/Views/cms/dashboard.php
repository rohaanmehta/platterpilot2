<?php
$counts = $counts ?? [
    'menus' => 0,
    'categories' => 0,
    'products' => 0,
    'today_orders' => 0,
    'today_amount' => 0,
    'week_orders' => 0,
    'week_amount' => 0,
    'month_orders' => 0,
    'month_amount' => 0,
];
$pageTitle = 'Dashboard';
$activePage = 'dashboard';
?>
<section class="cms-page-heading">
    <div>
        <p class="cms-eyebrow">YOUR WORKSPACE</p>
        <h1>Dashboard</h1>
        <p>Keep your digital menu organized and ready for guests.</p>
    </div>
</section>

<section class="cms-stat-grid cms-dashboard-stat-grid" aria-label="Menu overview">
    <article class="cms-stat cms-period-stat">
        <span>TODAY'S ORDERS</span>
        <div class="cms-period-stat-values">
            <div><strong><?= esc((string) $counts['today_orders']) ?> Orders ₹<?= esc(number_format((float) $counts['today_amount'], 0)) ?> Sale </strong><small>Orders</small></div>
        </div>
    </article>
    <article class="cms-stat cms-period-stat">
        <span>THIS WEEK'S ORDERS</span>
        <div class="cms-period-stat-values">
            <div><strong><?= esc((string) $counts['week_orders']) ?> Orders ₹<?= esc(number_format((float) $counts['week_amount'], 0)) ?> Sale </strong><small>Orders</small></div>
        </div>
    </article>
    <article class="cms-stat cms-period-stat">
        <span>THIS MONTH'S ORDERS</span>
        <div class="cms-period-stat-values">
            <div><strong><?= esc((string) $counts['month_orders']) ?> Orders ₹<?= esc(number_format((float) $counts['month_amount'], 0)) ?> Sale </strong><small>Orders</small></div>
        </div>
    </article>
    <article class="cms-stat"><span>YOUR MENUS</span><strong><?= esc((string) $counts['menus']) ?></strong><small>Owned by your account</small></article>
    <article class="cms-stat"><span>CATEGORIES</span><strong><?= esc((string) $counts['categories']) ?></strong><small>Across your menus</small></article>
    <article class="cms-stat"><span>PRODUCTS</span><strong><?= esc((string) $counts['products']) ?></strong><small>Dishes and drinks</small></article>
</section>

<?php if ($counts['menus'] === 0) { ?>
    <section class="cms-empty-state"><span class="cms-empty-icon" aria-hidden="true">▤</span>
        <h2>No menu is linked to this account</h2>
        <p>Your menu and its products will appear here once a menu is assigned to your account.</p><a class="cms-button cms-empty-cta" href="<?= site_url('cms/menu-settings') ?>">Create your menu</a>
    </section>
<?php } else { ?>
    <section class="cms-section-heading">
        <div>
            <p class="cms-eyebrow">QUICK ACCESS</p>
            <h2>Manage your menu</h2>
        </div>
    </section>
    <div class="cms-quick-links">
        <a href="<?= site_url('cms/products') ?>"><span class="cms-quick-icon">▤</span><span><strong>Products</strong><small>Add dishes, update prices, and manage visibility.</small></span><b aria-hidden="true">→</b></a>
        <a href="<?= site_url('cms/categories') ?>"><span class="cms-quick-icon cms-quick-icon-green">▦</span><span><strong>Categories</strong><small>Organize products into menu sections.</small></span><b aria-hidden="true">→</b></a>
    </div>
<?php } ?>