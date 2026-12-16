<?php
$reviews = $reviews ?? [];
$range = $range ?? 'last-year';
$rangeLabel = $rangeLabel ?? 'Last 1 year';
$startDate = $startDate ?? '';
$endDate = $endDate ?? '';
$filterError = $filterError ?? '';
?>
<section class="cms-page-heading cms-page-heading-row">
    <div>
        <p class="cms-eyebrow">CUSTOMER FEEDBACK</p>
        <h1>Reviews</h1>
    </div>
    <!-- <span class="cms-item-total"><//?= count($reviews) ?> reviews</span> -->
</section>

<?php if ($filterError !== '') { ?>
    <div class="cms-notice error" role="alert"><?= esc($filterError) ?></div>
<?php } ?>

<form class="cms-history-filters" action="<?= site_url('cms/reviews') ?>" method="get">
    <label class="cms-history-period">Date range
        <select id="reviews-range" name="range">
            <option value="last-year" <?= $range === 'last-year' ? 'selected' : '' ?>>Last 1 year</option>
            <option value="today" <?= $range === 'today' ? 'selected' : '' ?>>Today</option>
            <option value="week" <?= $range === 'week' ? 'selected' : '' ?>>This week</option>
            <option value="month" <?= $range === 'month' ? 'selected' : '' ?>>This month</option>
            <option value="year" <?= $range === 'year' ? 'selected' : '' ?>>This year</option>
            <option value="custom" <?= $range === 'custom' ? 'selected' : '' ?>>Custom range</option>
        </select>
    </label>
    <div class="cms-history-custom-range" id="reviews-custom-range" <?= $range === 'custom' ? '' : 'hidden' ?>>
        <label>From<input type="date" name="start_date" value="<?= esc($startDate) ?>"></label>
        <label>To<input type="date" name="end_date" value="<?= esc($endDate) ?>"></label>
    </div>
    <button class="cms-button cms-button-primary" type="submit">Apply filter</button>
</form>

<section class="cms-panel cms-table-panel cms-history-panel" aria-label="Customer reviews for <?= esc($rangeLabel) ?>">
    <div class="cms-history-table-scroll">
        <table class="cms-table cms-history-table">
            <thead>
                <tr><th>Order</th><th>Date</th><th>Items</th><th>Rating</th><th>Review</th></tr>
            </thead>
            <tbody>
                <?php if ($reviews === []) { ?>
                    <tr><td class="cms-table-empty" colspan="5">No reviews found for <?= esc(strtolower($rangeLabel)) ?>.</td></tr>
                <?php } else { ?>
                    <?php foreach ($reviews as $reviewIndex => $review) { ?>
                        <?php
                        $stars = max(1, min(5, (int) ($review['stars'] ?? 0)));
                        $createdAt = (string) ($review['created_at'] ?? '');
                        $createdTimestamp = $createdAt !== '' ? strtotime($createdAt) : false;
                        $itemsPopoverId = 'review-items-' . (int) $reviewIndex . '-' . (int) ($review['order_id'] ?? 0);
                        $itemsHeadingId = $itemsPopoverId . '-heading';
                        $reviewPopoverId = 'review-content-' . (int) $reviewIndex . '-' . (int) ($review['order_id'] ?? 0);
                        $reviewHeadingId = $reviewPopoverId . '-heading';
                        $reviewDescription = trim((string) ($review['description'] ?? ''));
                        ?>
                        <tr>
                            <td><strong>#<?= esc((string) ($review['order_id'] ?? '')) ?></strong></td>
                            <td>
                                <?php if ($createdTimestamp !== false) { ?>
                                    <time datetime="<?= esc(date(DATE_ATOM, $createdTimestamp)) ?>"><?= esc(date('M j, Y g:i a', $createdTimestamp)) ?></time>
                                <?php } else { ?>
                                    <span class="cms-history-no-items">Date unavailable</span>
                                <?php } ?>
                            </td>
                            <td>
                                <?php if (!empty($review['items'])) { ?>
                                    <button class="cms-history-items-trigger" type="button" aria-haspopup="dialog" aria-expanded="false" aria-controls="<?= esc($itemsPopoverId) ?>">Show items</button>
                                    <div class="cms-history-items-popover" id="<?= esc($itemsPopoverId) ?>" role="dialog" aria-labelledby="<?= esc($itemsHeadingId) ?>" tabindex="-1" hidden>
                                        <header>
                                            <h2 id="<?= esc($itemsHeadingId) ?>">Order #<?= esc((string) $review['order_id']) ?> items</h2>
                                            <button class="cms-history-items-close" type="button" aria-label="Close items">&times;</button>
                                        </header>
                                        <ul>
                                            <?php foreach ($review['items'] as $item) { ?>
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
                            <td><span class="cms-review-rating" aria-label="<?= esc((string) $stars) ?> out of 5 stars"><?= str_repeat('★', $stars) ?><small><?= esc((string) $stars) ?>/5</small></span></td>
                            <td>
                                <?php if ($reviewDescription !== '') { ?>
                                    <button class="cms-history-items-trigger" type="button" aria-haspopup="dialog" aria-expanded="false" aria-controls="<?= esc($reviewPopoverId) ?>">Show review</button>
                                    <div class="cms-history-items-popover" id="<?= esc($reviewPopoverId) ?>" role="dialog" aria-labelledby="<?= esc($reviewHeadingId) ?>" tabindex="-1" hidden>
                                        <header>
                                            <h2 id="<?= esc($reviewHeadingId) ?>">Order #<?= esc((string) ($review['order_id'] ?? '')) ?> review</h2>
                                            <button class="cms-history-items-close" type="button" aria-label="Close review">&times;</button>
                                        </header>
                                        <div class="cms-review-popover-content"><?= nl2br(esc($reviewDescription)) ?></div>
                                    </div>
                                <?php } else { ?>
                                    <span class="cms-history-no-items">No comment</span>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php } ?>
                <?php } ?>
            </tbody>
        </table>
    </div>
    <footer class="cms-history-total">
        <span>Total reviews</span>
        <strong><?= count($reviews) ?></strong>
    </footer>
</section>

<script>
    const reviewsRange = document.getElementById('reviews-range');
    const reviewsCustomRange = document.getElementById('reviews-custom-range');
    const reviewsCustomDateInputs = reviewsCustomRange.querySelectorAll('input[type="date"]');
    const updateReviewsCustomRange = () => {
        const isCustom = reviewsRange.value === 'custom';
        reviewsCustomRange.hidden = !isCustom;
        reviewsCustomDateInputs.forEach((input) => { input.required = isCustom; });
    };
    reviewsRange.addEventListener('change', updateReviewsCustomRange);
    updateReviewsCustomRange();

    let activeReviewItemsButton = null;
    let activeReviewItemsPopover = null;
    const closeReviewItemsPopover = (restoreFocus = false) => {
        if (activeReviewItemsButton === null || activeReviewItemsPopover === null) return;
        activeReviewItemsPopover.hidden = true;
        activeReviewItemsButton.setAttribute('aria-expanded', 'false');
        if (restoreFocus) activeReviewItemsButton.focus();
        activeReviewItemsButton = null;
        activeReviewItemsPopover = null;
    };
    const positionReviewItemsPopover = () => {
        if (activeReviewItemsButton === null || activeReviewItemsPopover === null) return;
        const buttonRect = activeReviewItemsButton.getBoundingClientRect();
        const popoverRect = activeReviewItemsPopover.getBoundingClientRect();
        const edge = 12;
        const gap = 8;
        const left = Math.max(edge, Math.min(buttonRect.left, window.innerWidth - popoverRect.width - edge));
        let top = buttonRect.bottom + gap;
        if (top + popoverRect.height > window.innerHeight - edge) top = buttonRect.top - popoverRect.height - gap;
        top = Math.max(edge, Math.min(top, window.innerHeight - popoverRect.height - edge));
        activeReviewItemsPopover.style.left = `${left}px`;
        activeReviewItemsPopover.style.top = `${top}px`;
    };

    document.querySelectorAll('.cms-history-items-trigger').forEach((button) => {
        const popover = document.getElementById(button.getAttribute('aria-controls'));
        button.addEventListener('click', () => {
            if (activeReviewItemsPopover === popover) {
                closeReviewItemsPopover();
                return;
            }
            closeReviewItemsPopover();
            activeReviewItemsButton = button;
            activeReviewItemsPopover = popover;
            popover.hidden = false;
            button.setAttribute('aria-expanded', 'true');
            positionReviewItemsPopover();
            popover.focus({ preventScroll: true });
        });
        popover.querySelector('.cms-history-items-close').addEventListener('click', () => closeReviewItemsPopover(true));
    });

    document.addEventListener('click', (event) => {
        if (activeReviewItemsPopover !== null && !activeReviewItemsPopover.contains(event.target) && !activeReviewItemsButton.contains(event.target)) {
            closeReviewItemsPopover();
        }
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') closeReviewItemsPopover(true);
    });
    window.addEventListener('resize', positionReviewItemsPopover);
    window.addEventListener('scroll', positionReviewItemsPopover, true);
</script>
