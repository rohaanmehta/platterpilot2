<?php
$orders = $orders ?? [];
$waiterCalls = $waiterCalls ?? [];
$menu = $menu ?? null;
$orderCounts = $orderCounts ?? [];
$statusLabels = [1 => 'Pending', 2 => 'Accepted', 3 => 'Rejected', 4 => 'Delivered'];
$statusClasses = [1 => 'is-pending', 2 => 'is-confirmed', 3 => 'is-rejected', 4 => 'is-delivered'];
$timeline = [];
foreach ($orders as $order) {
    $timeline[] = ['type' => 'order', 'created_at' => $order['created_at'], 'order' => $order];
}
foreach ($waiterCalls as $waiterCall) {
    $timeline[] = ['type' => 'waiter_call', 'created_at' => $waiterCall['created_at'], 'waiterCall' => $waiterCall];
}
usort($timeline, static function ($left, $right) {
    $timeOrder = strcmp((string) $right['created_at'], (string) $left['created_at']);
    if ($timeOrder !== 0) {
        return $timeOrder;
    }

    return $left['type'] === 'waiter_call' ? -1 : 1;
});
?>
<?php if ($menu === null) { ?>
    <section class="cms-empty-state">
        <h2>Create your menu first</h2>
        <p>Kitchen orders will appear here after a menu is created.</p>
        <a class="cms-button cms-empty-cta" href="<?= site_url('cms/menu-settings') ?>">Create your menu</a>
    </section>
<?php } elseif ($timeline !== []) { ?>
    <section class="cms-panel cms-table-panel cms-kitchen-table-panel" aria-label="Customer orders">
        <div class="cms-table-scroll">
            <table class="cms-table cms-kitchen-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Items</th>
                        <th>Status</th>
                        <th>Amount</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($timeline as $entry) { ?>
                        <?php if ($entry['type'] === 'waiter_call') { ?>
                            <?php $waiterCall = $entry['waiterCall']; ?>
                            <tr class="cms-kitchen-waiter-row">
                                <td><time datetime="<?= esc(date(DATE_ATOM, strtotime($waiterCall['created_at']))) ?>"><?= esc(date('d M Y H:i', strtotime($waiterCall['created_at']))) ?></time></td>

                                <td colspan="4"><strong><span class="cms-kitchen-waiter-badge">WAITER CALL</span></strong>
                                    <?php if ($waiterCall['table_no'] != 0) { ?>
                                        <small>Table No :<?= esc((string) $waiterCall['table_no']) ?> needs assistance</small><?php } ?>
                                </td>
                            </tr>
                            <?php continue; ?>
                        <?php } ?>
                        <?php $order = $entry['order']; ?>
                        <?php
                        $orderStatus = (int) $order['order_status'];
                        ?>
                        <tr>
                            <td>
                                <time datetime="<?= esc(date(DATE_ATOM, strtotime($order['created_at']))) ?>"><?= esc(date('d M Y H:i', strtotime($order['created_at']))) ?></time>
                                <small class="cms-kitchen-order-ref">Order #<?= esc((string) $order['id']) ?> · Guest :<?= esc((string) $order['customer_id']) ?></small>
                            </td>
                            <td>
                                <?php if (!empty($order['items'])) { ?>
                                    <!-- <ul class="cms-kitchen-items"> -->
                                    <?php foreach ($order['items'] as $item) { ?>
                                        <!-- <li> -->
                                        <span class="cms-history-no-items"><?= esc($item['product_name']) ?></span>
                                        <span class="cms-history-no-items">×<?= esc((string) $item['qty']) ?></span>
                                        <?php if ($item['is_takeaway'] == '1') { ?>
                                            <span class="cms-history-no-items"> ( Takeaway )</span>
                                        <?php } ?><br>


                                        <!-- </li> -->
                                    <?php } ?>
                                    <!-- </ul> -->
                                <?php } else { ?>
                                    <span class="cms-history-no-items">No item details</span>
                                <?php } ?>
                            </td>
                            <td>
                                <span class="cms-status <?= $statusClasses[$orderStatus] ?? 'is-hidden' ?>"><?= esc($statusLabels[$orderStatus] ?? 'Unknown') ?></span>
                            </td>
                            <td><strong>₹<?= esc(number_format((float) $order['total_amount'], 2)) ?></strong></td>
                            <td style="min-width:150px;">
                                <?php if ($orderStatus === 1) { ?>
                                    <div class="cms-kitchen-actions">
                                        <form action="<?= site_url('cms/kitchen/orders/' . $order['id']) ?>" method="post">
                                            <?= csrf_field() ?><input type="hidden" name="status" value="2">
                                            <button class="cms-button cms-button-primary" type="submit">Accept</button>
                                        </form>
                                        <form action="<?= site_url('cms/kitchen/orders/' . $order['id']) ?>" method="post">
                                            <?= csrf_field() ?><input type="hidden" name="status" value="3">
                                            <button class="cms-button cms-button-reject" type="submit">Reject</button>
                                        </form>
                                    </div>
                                <?php } else if ($orderStatus === 2) { ?>
                                    <div class="cms-kitchen-actions">
                                        <form action="<?= site_url('cms/kitchen/orders/' . $order['id']) ?>" method="post">
                                            <?= csrf_field() ?><input type="hidden" name="status" value="4">
                                            <button class="cms-button cms-button-primary" type="submit">Delivered</button>
                                        </form>
                                    </div>
                                <?php } else { ?>
                                    <span class="badge badge-pill badge-success">Completed</span>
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