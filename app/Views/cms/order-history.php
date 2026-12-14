<?php
$orders = $orders ?? [];
$range = $range ?? 'today';
$rangeLabel = $rangeLabel ?? 'Today';
$startDate = $startDate ?? '';
$endDate = $endDate ?? '';
$filterError = $filterError ?? '';
$statusFilter = $statusFilter ?? 'all';
$salesTotal = $salesTotal ?? 0;
$statusLabels = [1 => 'Pending', 2 => 'Confirmed', 3 => 'Rejected', 4 => 'Delivered'];
$statusClasses = [1 => 'is-pending', 2 => 'is-confirmed', 3 => 'is-rejected', 4 => 'is-delivered'];
?>
<section class="cms-page-heading cms-page-heading-row">
    <div>
        <p class="cms-eyebrow">ORDERS</p>
        <h1>Order History</h1>
    </div>
    <span class="cms-item-total"><?= count($orders) ?> orders</span>
</section>

<?php if ($filterError !== '') { ?>
    <div class="cms-notice error" role="alert"><?= esc($filterError) ?></div>
<?php } ?>

<form class="cms-history-filters" action="<?= site_url('cms/order-history') ?>" method="get">
    <label class="cms-history-period">Date range
        <select id="history-range" name="range">
            <option value="today" <?= $range === 'today' ? 'selected' : '' ?>>Today</option>
            <option value="week" <?= $range === 'week' ? 'selected' : '' ?>>This week</option>
            <option value="month" <?= $range === 'month' ? 'selected' : '' ?>>This month</option>
            <option value="year" <?= $range === 'year' ? 'selected' : '' ?>>This year</option>
            <option value="custom" <?= $range === 'custom' ? 'selected' : '' ?>>Custom range</option>
        </select>
    </label>
    <label class="cms-history-period">Status
        <select id="history-status" name="status">
            <option value="all" <?= $statusFilter === 'all' ? 'selected' : '' ?>>All statuses</option>
            <option value="1" <?= $statusFilter === '1' ? 'selected' : '' ?>>Pending</option>
            <option value="2" <?= $statusFilter === '2' ? 'selected' : '' ?>>Confirmed</option>
            <option value="3" <?= $statusFilter === '3' ? 'selected' : '' ?>>Rejected</option>
            <option value="4" <?= $statusFilter === '4' ? 'selected' : '' ?>>Delivered</option>
        </select>
    </label>
    <div class="cms-history-custom-range" id="history-custom-range" <?= $range === 'custom' ? '' : 'hidden' ?>>
        <label>From<input type="date" name="start_date" value="<?= esc($startDate) ?>"></label>
        <label>To<input type="date" name="end_date" value="<?= esc($endDate) ?>"></label>
    </div>
    <button class="cms-button cms-button-primary" type="submit">Apply filter</button>
</form>

<section class="cms-panel cms-table-panel cms-history-panel" aria-label="Orders for <?= esc($rangeLabel) ?>">
    <div class="cms-history-table-scroll">
        <table class="cms-table cms-history-table">
            <thead>
                <tr><th>Date</th><th>Status</th><th>Items</th><th>Amount</th></tr>
            </thead>
            <tbody>
                <?php if ($orders === []) { ?>
                    <tr><td class="cms-table-empty" colspan="6">No orders found for <?= esc(strtolower($rangeLabel)) ?>.</td></tr>
                <?php } else { ?>
                    <?php foreach ($orders as $order) { ?>
                        <?php
                        $orderStatus = (int) $order['order_status'];
                        $itemsPopoverId = 'history-items-' . (int) $order['id'];
                        $itemsHeadingId = $itemsPopoverId . '-heading';
                        ?>
                        <tr>
                            <td><time datetime="<?= esc(date(DATE_ATOM, strtotime($order['created_at']))) ?>"><?= esc(date('M j, Y g:i a', strtotime($order['created_at']))) ?></time></td>
                            <td><span class="cms-status <?= $statusClasses[$orderStatus] ?? 'is-hidden' ?>"><?= esc($statusLabels[$orderStatus] ?? 'Unknown') ?></span></td>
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
                        </tr>
                    <?php } ?>
                <?php } ?>
            </tbody>
        </table>
    </div>
    <footer class="cms-history-total">
        <span>Total amount</span>
        <strong>₹<?= esc(number_format((float) $salesTotal, 2)) ?></strong>
    </footer>
</section>

<script>
    const historyRange = document.getElementById('history-range');
    const customRange = document.getElementById('history-custom-range');
    const customDateInputs = customRange.querySelectorAll('input[type="date"]');
    const updateCustomRange = () => {
        const isCustom = historyRange.value === 'custom';
        customRange.hidden = !isCustom;
        customDateInputs.forEach((input) => { input.required = isCustom; });
    };
    historyRange.addEventListener('change', updateCustomRange);
    updateCustomRange();

    let activeItemsButton = null;
    let activeItemsPopover = null;
    const closeItemsPopover = (restoreFocus = false) => {
        if (activeItemsButton === null || activeItemsPopover === null) return;
        activeItemsPopover.hidden = true;
        activeItemsButton.setAttribute('aria-expanded', 'false');
        if (restoreFocus) activeItemsButton.focus();
        activeItemsButton = null;
        activeItemsPopover = null;
    };
    const positionItemsPopover = () => {
        if (activeItemsButton === null || activeItemsPopover === null) return;
        const buttonRect = activeItemsButton.getBoundingClientRect();
        const popoverRect = activeItemsPopover.getBoundingClientRect();
        const edge = 12;
        const gap = 8;
        const left = Math.max(edge, Math.min(buttonRect.left, window.innerWidth - popoverRect.width - edge));
        let top = buttonRect.bottom + gap;
        if (top + popoverRect.height > window.innerHeight - edge) {
            top = buttonRect.top - popoverRect.height - gap;
        }
        top = Math.max(edge, Math.min(top, window.innerHeight - popoverRect.height - edge));
        activeItemsPopover.style.left = `${left}px`;
        activeItemsPopover.style.top = `${top}px`;
    };

    document.querySelectorAll('.cms-history-items-trigger').forEach((button) => {
        const popover = document.getElementById(button.getAttribute('aria-controls'));
        button.addEventListener('click', () => {
            if (activeItemsPopover === popover) {
                closeItemsPopover();
                return;
            }
            closeItemsPopover();
            activeItemsButton = button;
            activeItemsPopover = popover;
            popover.hidden = false;
            button.setAttribute('aria-expanded', 'true');
            positionItemsPopover();
            popover.focus({ preventScroll: true });
        });
        popover.querySelector('.cms-history-items-close').addEventListener('click', () => closeItemsPopover(true));
    });

    document.addEventListener('click', (event) => {
        if (activeItemsPopover !== null && !activeItemsPopover.contains(event.target) && !activeItemsButton.contains(event.target)) {
            closeItemsPopover();
        }
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') closeItemsPopover(true);
    });
    window.addEventListener('resize', positionItemsPopover);
    window.addEventListener('scroll', positionItemsPopover, true);
</script>