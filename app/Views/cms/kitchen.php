<?php
$orders = $orders ?? [];
$waiterCalls = $waiterCalls ?? [];
$menu = $menu ?? null;
$orderCounts = $orderCounts ?? [];
$liveData = ['orders' => $orders, 'waiterCalls' => $waiterCalls, 'orderCounts' => $orderCounts];
$liveVersion = hash('sha256', serialize([$menu['id'] ?? null, $liveData]));
$pageTitle = 'Kitchen';
$activePage = 'kitchen';
?>
<section class="cms-page-heading cms-page-heading-row" style="margin-bottom: 2px;">
    <div class="cms-kitchen-heading">
        <h1>Kitchen</h1>
        <div class="cms-kitchen-heading-meta" style="display:flex;align-items:end;">
            <p class="cms-kitchen-last-updated">Last updated <time id="kitchen-last-updated"></time></p>
            <div class="cms-kitchen-counts" aria-label="Order counts" style="margin-left: 16px;">
                <span><strong id="kitchen-pending-count"><?= esc((string) (int) ($orderCounts['pending_orders'] ?? 0)) ?></strong><small>Pending</small></span>
                <span><strong id="kitchen-completed-count"><?= esc((string) (int) ($orderCounts['completed_orders'] ?? 0)) ?></strong><small>Completed</small></span>
            </div>
        </div>
    </div>
</section>

<div id="kitchen-live-data" data-version="<?= esc($liveVersion) ?>" data-latest-order-id="<?= esc((string) (int) ($orderCounts['latest_order_id'] ?? 0)) ?>" aria-live="polite">
    <?= view('cms/kitchen-live-data', ['menu' => $menu, 'orders' => $orders, 'waiterCalls' => $waiterCalls, 'orderCounts' => $orderCounts]) ?>
</div>
<div id="kitchen-notifications" class="cms-kitchen-notifications" aria-live="polite" aria-atomic="false"></div>

<script>
    const kitchenLiveData = document.getElementById('kitchen-live-data');
    const kitchenNotifications = document.getElementById('kitchen-notifications');
    let lastSeenOrderId = Number(kitchenLiveData.dataset.latestOrderId || 0);
    let kitchenUpdateInFlight = false;
    let kitchenRefreshQueued = false;
    const lastUpdated = document.getElementById('kitchen-last-updated');

    const updateLastUpdated = () => {
        const updatedAt = new Date();
        lastUpdated.dateTime = updatedAt.toISOString();
        lastUpdated.textContent = updatedAt.toLocaleTimeString([], {
            hour: 'numeric',
            minute: '2-digit',
            second: '2-digit'
        });
    };
    updateLastUpdated();

    const showNewOrderNotification = () => {
        showKitchenNotification('New order received! Hooray!');
    };
    const showKitchenNotification = (message, isError = false) => {
        const toast = document.createElement('div');
        toast.className = `cms-kitchen-toast${isError ? ' is-error' : ''}`;
        toast.setAttribute('role', 'status');
        toast.textContent = message;
        kitchenNotifications.append(toast);
        window.setTimeout(() => {
            toast.classList.add('is-leaving');
            window.setTimeout(() => toast.remove(), 220);
        }, 6000);
    };

    kitchenLiveData.addEventListener('submit', async (event) => {
        const form = event.target.closest('.cms-kitchen-actions form');
        if (!form) return;
        event.preventDefault();

        const submitButton = form.querySelector('button[type="submit"]');
        if (submitButton) submitButton.disabled = true;

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
            });
            const result = await response.json();
            if (!response.ok || !result.success) throw new Error(result.message || 'Could not update order.');

            showKitchenNotification(result.message);
            await refreshKitchenData();
        } catch (error) {
            showKitchenNotification(error.message || 'Could not update order.', true);
            if (submitButton) submitButton.disabled = false;
        }
    });
    const refreshKitchenData = async () => {
        if (kitchenUpdateInFlight) {
            kitchenRefreshQueued = true;
            return;
        }
        kitchenUpdateInFlight = true;
        try {
            const updatesUrl = new URL('<?= site_url('cms/kitchen/updates') ?>', window.location.origin);
            updatesUrl.searchParams.set('after_id', String(lastSeenOrderId));
            const response = await fetch(updatesUrl, {
                cache: 'no-store',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
            });
            if (!response.ok) return;
            const update = await response.json();
            updateLastUpdated();
            (update.newOrderIds || []).forEach(showNewOrderNotification);
            lastSeenOrderId = Math.max(lastSeenOrderId, Number(update.latestOrderId || 0));
            document.getElementById('kitchen-pending-count').textContent = String(Number(update.pendingOrders || 0));
            document.getElementById('kitchen-completed-count').textContent = String(Number(update.completedOrders || 0));
            if (update.version && update.version !== kitchenLiveData.dataset.version) {
                kitchenLiveData.innerHTML = update.html;
                kitchenLiveData.dataset.version = update.version;
                kitchenLiveData.dataset.latestOrderId = String(lastSeenOrderId);
            }
        } catch (error) {
            console.error('Kitchen update failed:', error);
        } finally {
            kitchenUpdateInFlight = false;
            if (kitchenRefreshQueued) {
                kitchenRefreshQueued = false;
                refreshKitchenData();
            }
        }
    };

    window.setInterval(refreshKitchenData, 5000);
</script>