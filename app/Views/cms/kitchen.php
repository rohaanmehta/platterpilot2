<?php
$orders = $orders ?? [];
$menu = $menu ?? null;
$orderCounts = $orderCounts ?? [];
$liveData = ['orders' => $orders, 'orderCounts' => $orderCounts];
$liveVersion = hash('sha256', serialize([$menu['id'] ?? null, $liveData]));
$pageTitle = 'Kitchen';
$activePage = 'kitchen';
?>
<section class="cms-page-heading cms-page-heading-row" style="margin-bottom: 2px;">
    <div class="cms-kitchen-heading">
        <h1>Kitchen</h1>
        <p class="cms-kitchen-last-updated">Last updated <time id="kitchen-last-updated"></time></p>
    </div>
</section>

<div id="kitchen-live-data" data-version="<?= esc($liveVersion) ?>" data-latest-order-id="<?= esc((string) (int) ($orderCounts['latest_order_id'] ?? 0)) ?>" aria-live="polite">
    <?= view('cms/kitchen-live-data', ['menu' => $menu, 'orders' => $orders, 'orderCounts' => $orderCounts]) ?>
</div>
<div id="kitchen-notifications" class="cms-kitchen-notifications" aria-live="polite" aria-atomic="false"></div>

<script>
    const kitchenLiveData = document.getElementById('kitchen-live-data');
    const kitchenNotifications = document.getElementById('kitchen-notifications');
    let lastSeenOrderId = Number(kitchenLiveData.dataset.latestOrderId || 0);
    let activeItemsButton = null;
    let activeItemsPopover = null;
    let kitchenUpdateInFlight = false;
    let kitchenRefreshQueued = false;
    const lastUpdated = document.getElementById('kitchen-last-updated');

    const updateLastUpdated = () => {
        const updatedAt = new Date();
        lastUpdated.dateTime = updatedAt.toISOString();
        lastUpdated.textContent = updatedAt.toLocaleTimeString([], { hour: 'numeric', minute: '2-digit', second: '2-digit' });
    };
    updateLastUpdated();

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
        if (top + popoverRect.height > window.innerHeight - edge) top = buttonRect.top - popoverRect.height - gap;
        top = Math.max(edge, Math.min(top, window.innerHeight - popoverRect.height - edge));
        activeItemsPopover.style.left = `${left}px`;
        activeItemsPopover.style.top = `${top}px`;
    };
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

    kitchenLiveData.addEventListener('click', (event) => {
        const closeButton = event.target.closest('.cms-history-items-close');
        if (closeButton) {
            closeItemsPopover(true);
            return;
        }

        const button = event.target.closest('.cms-history-items-trigger');
        if (!button) return;
        const popover = document.getElementById(button.getAttribute('aria-controls'));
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
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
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
    document.addEventListener('click', (event) => {
        if (activeItemsPopover !== null && !activeItemsPopover.contains(event.target) && !activeItemsButton.contains(event.target)) closeItemsPopover();
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') closeItemsPopover(true);
    });
    window.addEventListener('resize', positionItemsPopover);
    window.addEventListener('scroll', positionItemsPopover, true);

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
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!response.ok) return;
            const update = await response.json();
            updateLastUpdated();
            (update.newOrderIds || []).forEach(showNewOrderNotification);
            lastSeenOrderId = Math.max(lastSeenOrderId, Number(update.latestOrderId || 0));
            if (update.version && update.version !== kitchenLiveData.dataset.version) {
                closeItemsPopover();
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