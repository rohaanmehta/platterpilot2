<?php
$menu = $menu ?? null;
$menuUrl = $menuUrl ?? '';
$callToWaiterEnabled = $menu !== null && (int) ($menu['call_to_waiter'] ?? 0) === 1;
$pageTitle = 'QR Codes';
$activePage = 'qr-codes';
?>
<section class="cms-page-heading">
    <div>
        <p class="cms-eyebrow">TABLE ACCESS</p>
        <h1>QR Codes</h1>
        <p>Generate a unique menu QR code for each table.</p>
    </div>
</section>

<?php if ($menu === null) { ?>
    <section class="cms-empty-state">
        <span class="cms-empty-icon" aria-hidden="true">▦</span>
        <h2>Create your menu first</h2>
        <p>QR codes will link to your public menu.</p>
        <a class="cms-button cms-empty-cta" href="<?= site_url('cms/menu-settings') ?>">Create your menu</a>
    </section>
<?php } else { ?>
    <section class="cms-panel cms-qr-controls">
        <form class="cms-qr-generator" action="<?= site_url('cms/qr-codes/call-to-waiter') ?>" method="post">
            <?= csrf_field() ?>
            <label for="call-to-waiter">Call to Waiter service<select id="call-to-waiter" name="call_to_waiter" required>
                <option value="1" <?= $callToWaiterEnabled ? 'selected' : '' ?>>Yes</option>
                <option value="0" <?= !$callToWaiterEnabled ? 'selected' : '' ?>>No</option>
            </select></label>
            <button class="cms-button cms-button-primary" type="submit">Save setting</button>
            <small class="cms-qr-help">Call to Waiter lets guests request assistance; the system will generate a notification for staff. When enabled, each QR code includes its table number.</small>
        </form>
    </section>

    <section class="cms-panel cms-qr-controls">
        <form id="qr-generator-form" class="cms-qr-generator">
            <?php if ($callToWaiterEnabled) { ?>
                <label for="table-count">Number of tables</label>
                <input id="table-count" name="table_count" type="number" min="1" max="100" value="10" required>
            <?php } else { ?>
                <p class="cms-qr-help">Call to Waiter is disabled. Generate one QR code for the menu.</p>
            <?php } ?>
            <button class="cms-button cms-button-primary" type="submit">Generate QR codes</button>
            <button class="cms-button cms-qr-print" id="print-qr-codes" type="button" disabled>Print</button>
        </form>
    </section>

    <section class="cms-qr-grid" id="qr-code-grid" aria-live="polite"></section>

    <script type="module">
        const menuUrl = <?= json_encode($menuUrl, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        const callToWaiterEnabled = <?= $callToWaiterEnabled ? 'true' : 'false' ?>;
        const generatorForm = document.querySelector('#qr-generator-form');
        const tableCountInput = document.querySelector('#table-count');
        const qrGrid = document.querySelector('#qr-code-grid');
        const printButton = document.querySelector('#print-qr-codes');

        generatorForm.addEventListener('submit', async event => {
            event.preventDefault();
            const tableCount = callToWaiterEnabled ? Number.parseInt(tableCountInput.value, 10) : 1;
            if (!Number.isInteger(tableCount) || tableCount < 1 || tableCount > 100) return;

            qrGrid.replaceChildren();
            printButton.disabled = true;

            let QRCode;
            try {
                ({ default: QRCode } = await import('https://cdn.jsdelivr.net/npm/qrcode@1.5.4/+esm'));
            } catch (error) {
                const message = document.createElement('p');
                message.className = 'cms-table-empty';
                message.textContent = 'Could not load the QR generator. Check your internet connection and try again.';
                qrGrid.append(message);
                return;
            }

            const renderTasks = [];

            for (let tableNumber = 1; tableNumber <= tableCount; tableNumber += 1) {
                const tableUrl = new URL(menuUrl, window.location.origin);
                if (callToWaiterEnabled) tableUrl.searchParams.set('table', String(tableNumber));

                const card = document.createElement('article');
                card.className = 'cms-qr-card';

                const heading = document.createElement('h2');
                heading.textContent = callToWaiterEnabled ? `Table ${tableNumber}` : 'Scan for Menu';

                const canvas = document.createElement('canvas');
                canvas.width = 200;
                canvas.height = 200;
                canvas.setAttribute('aria-label', `QR code for table ${tableNumber}`);

                const address = document.createElement('code');
                address.textContent = tableUrl.toString();

                const download = document.createElement('button');
                download.className = 'cms-action-link cms-qr-download';
                download.type = 'button';
                download.textContent = 'Download PNG';
                download.disabled = true;
                download.addEventListener('click', () => {
                    const link = document.createElement('a');
                    link.download = callToWaiterEnabled ? `menu-table-${tableNumber}.png` : 'menu-qr-code.png';
                    link.href = canvas.toDataURL('image/png');
                    link.click();
                });

                card.append(heading, canvas, address, download);
                qrGrid.append(card);

                renderTasks.push(QRCode.toCanvas(canvas, tableUrl.toString(), { width: 200, margin: 1 })
                    .then(() => { download.disabled = false; })
                    .catch(() => { address.textContent = 'Could not generate this QR code.'; }));
            }

            await Promise.all(renderTasks);
            printButton.disabled = false;
        });

        printButton.addEventListener('click', () => window.print());
    </script>
<?php } ?>