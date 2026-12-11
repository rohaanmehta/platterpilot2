<?php
$orders = $orders ?? [];
$menu = $menu ?? null;
$orderCounts = $orderCounts ?? [];
$statusLabels = [1 => 'Pending', 2 => 'Confirmed', 3 => 'Rejected'];
$statusClasses = [1 => 'is-pending', 2 => 'is-confirmed', 3 => 'is-rejected'];
?>
<!-- <div class="cms-kitchen-counts" aria-label="Order counts">
    <span><strong><?= esc((string) (int) ($orderCounts['total_orders'] ?? 0)) ?></strong><small>Total</small></span>
    <span><strong><?= esc((string) (int) ($orderCounts['pending_orders'] ?? 0)) ?></strong><small>Pending</small></span>
    <span><strong><?= esc((string) (int) ($orderCounts['rejected_orders'] ?? 0)) ?></strong><small>Rejected</small></span>
</div> -->

<?php if ($menu === null) { ?>
    <section class="cms-empty-state">
        <h2>Create your menu first</h2>
        <p>Kitchen orders will appear here after a menu is created.</p>
        <a class="cms-button cms-empty-cta" href="<?= site_url('cms/menu-settings') ?>">Create your menu</a>
    </section>
<?php } elseif ($orders !== []) { ?>
    <section class="cms-panel cms-table-panel cms-kitchen-table-panel" aria-label="Customer orders">
        <div class="cms-table-scroll">
            <table class="cms-table cms-kitchen-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Items</th>
                        <th>Amount</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order) { ?>
                        <?php
                        $orderStatus = (int) $order['order_status'];
                        $itemsPopoverId = 'kitchen-items-' . (int) $order['id'];
                        $itemsHeadingId = $itemsPopoverId . '-heading';
                        ?>
                        <tr>
                            <td>
                                <time datetime="<?= esc(date(DATE_ATOM, strtotime($order['created_at']))) ?>"><?= esc(date('M j, Y g:i a', strtotime($order['created_at']))) ?></time>
                                <small class="cms-kitchen-order-ref">Order #<?= esc((string) $order['id']) ?> · Guest #<?= esc((string) $order['customer_id']) ?></small>
                            </td>
                            <td>
                                <span class="cms-status <?= $statusClasses[$orderStatus] ?? 'is-hidden' ?>"><?= esc($statusLabels[$orderStatus] ?? 'Unknown') ?></span>
                            </td>
                            <td>
                                <?php if (!empty($order['items'])) { ?>
                                    <button class="cms-history-items-trigger" type="button" aria-haspopup="dialog" aria-expanded="false" aria-controls="<?= esc($itemsPopoverId) ?>">Show items</button>
                                    <div class="cms-history-items-popover" id="<?= esc($itemsPopoverId) ?>" role="dialog" aria-labelledby="<?= esc($itemsHeadingId) ?>" tabindex="-1" hidden>
                                        <header>
                                            <h2 id="<?= esc($itemsHeadingId) ?>">Order #<?= esc((string) $order['id']) ?> items</h2>
                                            <button class="cms-history-items-close" type="button" aria-label="Close items">&times;</button>
                                        </header>
                                        <ul>
                                            <?php foreach ($order['items'] as $item) { ?>
                                                <li>
                                                    <div><span><?= esc($item['product_name']) ?></span><small>Qty <?= esc((string) $item['qty']) ?> × ₹<?= esc(number_format((float) $item['price'], 2)) ?></small></div>
                                                    <strong>₹<?= esc(number_format((int) $item['qty'] * (float) $item['price'], 2)) ?></strong>
                                                </li>
                                            <?php } ?>
                                        </ul>
                                    </div>
                                <?php } else { ?>
                                    <span class="cms-history-no-items">No item details</span>
                                <?php } ?>
                            </td>
                            <td><strong>₹<?= esc(number_format((float) $order['total_amount'], 2)) ?></strong></td>
                            <td style="min-width:150px;">
                                <?php if ($orderStatus === 1) { ?>
                                    <div class="cms-kitchen-actions">
                                        <form action="<?= site_url('cms/kitchen/orders/' . $order['id']) ?>" method="post">
                                            <?= csrf_field() ?><input type="hidden" name="status" value="2">
                                            <button class="cms-button cms-button-primary" type="submit">Confirm</button>
                                        </form>
                                        <form action="<?= site_url('cms/kitchen/orders/' . $order['id']) ?>" method="post">
                                            <?= csrf_field() ?><input type="hidden" name="status" value="3">
                                            <button class="cms-button cms-button-reject" type="submit">Reject</button>
                                        </form>
                                    </div>
                                <?php } else { ?>
                                    <span class="cms-history-no-items">—</span>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </section>
<?php } else { ?>
    <section class="cms-empty-state cms-kitchen-empty">
        <span class="cms-empty-icon" aria-hidden="true">♨</span>
        <h2>No customer orders yet</h2>
        <p>New orders from your menu will appear here.</p>
    </section>
<?php } ?>