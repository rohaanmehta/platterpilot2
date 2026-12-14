<?php helper('form'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Create a beautiful digital menu for your restaurant with PlatterPilot. Share it instantly with a QR code.">
    <title>PlatterPilot | Digital Menu Maker</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('public/assets/css/homepage.css') ?>?v=<?= filemtime(FCPATH . 'public/assets/css/homepage.css') ?>">
</head>
<body class="home-page" data-auth-form="<?= esc($authForm ?? '') ?>">
    <header class="home-header" id="top">
        <div class="home-shell home-header-inner">
            <a class="home-brand" href="<?= site_url('/') ?>" aria-label="PlatterPilot home">
                <span class="home-brand-mark">P</span>
                <span class="home-brand-name">PlatterPilot<small>MENU MAKER</small></span>
            </a>

            <nav class="home-nav" aria-label="Main navigation">
                <a href="#features">Features</a>
                <a href="#how-it-works">How it works</a>
            </nav>

            <a class="home-header-cta" href="#how-it-works">Explore the steps <span aria-hidden="true"></span></a>
            <div class="home-auth-actions">
                <?php if (!empty($authUser)) { ?>
                    <span class="home-user-name">Hi, <?= esc($authUser['name']) ?></span>
                    <details class="home-admin-menu">
                        <summary class="home-auth-button home-auth-admin">Admin <span aria-hidden="true"></span></summary>
                        <div class="home-admin-dropdown">
                            <a href="<?= site_url('cms') ?>">Menu Maker</a>
                            <form action="<?= site_url('logout') ?>" method="post">
                                <?= csrf_field() ?>
                                <button type="submit">Log out</button>
                            </form>
                        </div>
                    </details>
                <?php } else { ?>
                    <button class="home-auth-button home-auth-login" type="button" data-open-auth="login">Log in</button>
                    <button class="home-auth-button home-auth-register" type="button" data-open-auth="register">Register</button>
                <?php } ?>
            </div>
        </div>
    </header>

    <?php if (!empty($authMessage)) { ?>
        <!-- <p class="home-auth-notice" role="status"><//?= esc($authMessage) ?></p> -->
    <?php } ?>

    <dialog class="auth-dialog" id="login-dialog" aria-labelledby="login-title">
        <div class="auth-dialog-heading">
            <div>
                <p class="auth-dialog-eyebrow">WELCOME BACK</p>
                <h2 id="login-title">Log in to PlatterPilot</h2>
            </div>
            <button class="auth-dialog-close" type="button" aria-label="Close login dialog">×</button>
        </div>
        <p class="auth-dialog-description">Sign in to manage your restaurant menu.</p>
        <?php if (($authForm ?? '') === 'login') { ?>
            <?php foreach (($authErrors ?? []) as $error) { ?>
                <p class="auth-feedback" role="alert"><?= esc($error) ?></p>
            <?php } ?>
        <?php } ?>
        <form class="auth-form" action="<?= site_url('login') ?>" method="post">
            <?= csrf_field() ?>
            <label for="login-email">Email</label>
            <input id="login-email" name="email" type="email" autocomplete="email" maxlength="150" value="<?= esc($authOld['email'] ?? '') ?>" required>
            <label for="login-password">Password</label>
            <div class="auth-password-field">
                <input id="login-password" name="password" type="password" autocomplete="current-password" required>
                <button class="auth-password-toggle" type="button" data-password-toggle="login-password" aria-label="Show password" aria-pressed="false">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z" stroke="currentColor" stroke-width="1.8"></path><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.8"></circle></svg>
                </button>
            </div>
            <button class="auth-submit" type="submit">Log in</button>
        </form>
        <p class="auth-dialog-switch">New to PlatterPilot? <button type="button" data-open-auth="register">Create an account</button></p>
    </dialog>

    <dialog class="auth-dialog" id="register-dialog" aria-labelledby="register-title">
        <div class="auth-dialog-heading">
            <div>
                <p class="auth-dialog-eyebrow">GET STARTED</p>
                <h2 id="register-title">Create your account</h2>
            </div>
            <button class="auth-dialog-close" type="button" aria-label="Close registration dialog">×</button>
        </div>
        <p class="auth-dialog-description">Set up an account to start managing your digital menu.</p>
        <?php if (($authForm ?? '') === 'register') { ?>
            <?php foreach (($authErrors ?? []) as $error) { ?>
                <p class="auth-feedback" role="alert"><?= esc($error) ?></p>
            <?php } ?>
        <?php } ?>
        <form class="auth-form" action="<?= site_url('register') ?>" method="post">
            <?= csrf_field() ?>
            <label for="register-name">Name</label>
            <input id="register-name" name="name" type="text" autocomplete="name" maxlength="100" value="<?= esc($authOld['name'] ?? '') ?>" required>
            <label for="register-number">Phone number</label>
            <input id="register-number" name="number" type="tel" autocomplete="tel" maxlength="20" value="<?= esc($authOld['number'] ?? '') ?>" required>
            <label for="register-email">Email</label>
            <input id="register-email" name="email" type="email" autocomplete="email" maxlength="150" value="<?= esc($authOld['email'] ?? '') ?>" required>
            <label for="register-password">Password</label>
            <div class="auth-password-field">
                <input id="register-password" name="password" type="password" autocomplete="new-password" minlength="8" maxlength="72" required>
                <button class="auth-password-toggle" type="button" data-password-toggle="register-password" aria-label="Show password" aria-pressed="false">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z" stroke="currentColor" stroke-width="1.8"></path><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.8"></circle></svg>
                </button>
            </div>
            <button class="auth-submit" type="submit">Create account</button>
        </form>
        <p class="auth-dialog-switch">Already registered? <button type="button" data-open-auth="login">Log in</button></p>
    </dialog>

    <main>
        <section class="home-hero">
            <div class="home-shell home-hero-grid">
                <div class="home-hero-copy">
                    <p class="home-eyebrow"><span></span> DIGITAL MENUS, MADE SIMPLE</p>
                    <h1>Your menu deserves<br>a <em>better table.</em></h1>
                    <p class="home-hero-description">Create a polished online menu that is easy to browse, simple to update, and ready to share with every guest.</p>
                    <div class="home-hero-actions">
                        <a class="home-button home-button-primary" href="#how-it-works">See how it works <span aria-hidden="true">→</span></a>
                        <a class="home-button home-button-secondary" href="#features">Explore features</a>
                    </div>
                    <div class="home-hero-note">
                        <span class="home-check" aria-hidden="true">✓</span>
                        <span>One menu link. A better guest experience.</span>
                    </div>
                </div>

                <div class="home-hero-visual" aria-label="Preview of a restaurant digital menu">
                    <div class="home-visual-orbit home-visual-orbit-one"></div>
                    <div class="home-visual-orbit home-visual-orbit-two"></div>
                    <article class="menu-preview-card">
                        <div class="menu-preview-header">
                            <span class="preview-brand-mark">S</span>
                            <div><strong>Saturday Kitchen</strong><small>FRESH &amp; LOCAL</small></div>
                            <span class="preview-menu-dots" aria-hidden="true">•••</span>
                        </div>
                        <div class="menu-preview-photo">
                            <img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&amp;fit=crop&amp;w=900&amp;q=85" alt="Fresh salad bowl">
                            <span>MADE WITH CARE</span>
                        </div>
                        <div class="menu-preview-content">
                            <p class="preview-kicker">GUEST FAVOURITES</p>
                            <div class="preview-dish">
                                <span class="preview-dish-icon preview-dish-icon-green" aria-hidden="true"></span>
                                <span class="preview-dish-copy"><strong>Garden grain bowl</strong><small>Greens, grains &amp; a bright herb dressing</small></span>
                                <b>₹320</b>
                            </div>
                            <div class="preview-dish">
                                <span class="preview-dish-icon preview-dish-icon-orange" aria-hidden="true"></span>
                                <span class="preview-dish-copy"><strong>Roasted tomato toast</strong><small>Sourdough, whipped ricotta &amp; basil</small></span>
                                <b>₹260</b>
                            </div>
                        </div>
                    </article>
                    <div class="home-qr-card">
                        <span class="qr-symbol" aria-hidden="true">
                            <svg viewBox="0 0 32 32" fill="none">
                                <path d="M4 4h9v9H4zM19 4h9v9h-9zM4 19h9v9H4z" stroke="currentColor" stroke-width="3"></path>
                                <path d="M19 19h4v4h-4zM25 19h3v3h-3zM19 25h3v3h-3zM25 25h3v3h-3z" fill="currentColor"></path>
                            </svg>
                        </span>
                        <span><strong>Ready to share</strong><small>One quick scan to your menu</small></span>
                    </div>
                    <span class="home-sparkle home-sparkle-one" aria-hidden="true">✦</span>
                    <span class="home-sparkle home-sparkle-two" aria-hidden="true">✦</span>
                </div>
            </div>
        </section>

        <section class="home-benefits" aria-label="PlatterPilot benefits">
            <div class="home-shell home-benefits-inner">
                <p>MADE FOR THE WAY RESTAURANTS WORK TODAY</p>
                <div><span>Easy to update</span><i></i><span>Beautiful on every screen</span><i></i><span>Simple to share</span></div>
            </div>
        </section>

        <section class="home-features home-section" id="features">
            <div class="home-shell">
                <div class="home-section-heading">
                    <p class="home-eyebrow"><span></span> A MENU THAT WORKS HARDER</p>
                    <h2>Less menu admin.<br><em>More hospitality.</em></h2>
                    <p>Everything you need to present your dishes clearly and keep your menu up to date.</p>
                </div>

                <div class="home-feature-grid">
                    <article class="home-feature-card">
                        <span class="home-feature-icon feature-icon-menu" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M6 4h12a2 2 0 0 1 2 2v14H8a2 2 0 0 1-2-2V4Z" stroke="currentColor" stroke-width="1.8"></path><path d="M6 17a3 3 0 0 1 3-3h11M10 8h6M10 11h6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"></path></svg>
                        </span>
                        <h3>A menu that feels like yours</h3>
                        <p>Showcase your dishes with a clean, welcoming menu designed around your restaurant.</p>
                    </article>
                    <article class="home-feature-card">
                        <span class="home-feature-icon feature-icon-update" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M20 7v5h-5M4 17v-5h5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"></path><path d="M5.5 9A7 7 0 0 1 18 6l2 2M4 16l2 2a7 7 0 0 0 12.5-3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                        </span>
                        <h3>Updates without the reprint</h3>
                        <p>Refresh dish details and prices online, so your guests always see the latest menu.</p>
                    </article>
                    <article class="home-feature-card">
                        <span class="home-feature-icon feature-icon-share" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><rect x="4" y="4" width="6" height="6" rx="1" stroke="currentColor" stroke-width="1.8"></rect><rect x="14" y="4" width="6" height="6" rx="1" stroke="currentColor" stroke-width="1.8"></rect><rect x="4" y="14" width="6" height="6" rx="1" stroke="currentColor" stroke-width="1.8"></rect><path d="M14 14h3v3h-3zM18 18h2M18 14h2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                        </span>
                        <h3>Easy to share with a scan</h3>
                        <p>Give guests a quick way to open your menu from their own phone at the table.</p>
                    </article>
                </div>

                <div class="home-roadmap">
                    <div class="home-roadmap-heading">
                        <div>
                            <p class="home-eyebrow"><span></span> ON THE ROADMAP</p>
                            <h3>More useful tools for your team</h3>
                        </div>
                        <span class="home-roadmap-label">PLANNED FEATURES</span>
                    </div>
                    <div class="home-roadmap-grid">
                        <article class="home-feature-card home-planned-card">
                            <span class="home-feature-icon feature-icon-waiter" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none"><path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                            </span>
                            <span class="home-feature-status">PLANNED</span>
                            <h3>Call a waiter</h3>
                            <p>Guest requests can alert the restaurant admin console so staff can respond.</p>
                        </article>
                        <article class="home-feature-card home-planned-card">
                            <span class="home-feature-icon feature-icon-history" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none"><path d="M3 12a9 9 0 1 0 2.64-6.36L3 8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"></path><path d="M3 3v5h5M12 7v5l3 2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                            </span>
                            <span class="home-feature-status">PLANNED</span>
                            <h3>Food order history</h3>
                            <p>Review previous orders in one place and keep service details easy to find.</p>
                        </article>
                        <article class="home-feature-card home-planned-card">
                            <span class="home-feature-icon feature-icon-collection" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none"><path d="M4 19V5M4 19h17M8 16v-4M13 16V8M18 16V5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                            </span>
                            <span class="home-feature-status">PLANNED</span>
                            <h3>Daily &amp; monthly collection</h3>
                            <p>See today's total and your month-to-date collection at a glance.</p>
                        </article>
                        <article class="home-feature-card home-planned-card">
                            <span class="home-feature-icon feature-icon-best-seller" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none"><path d="m3 17 6-6 4 4 8-9M15 6h6v6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"></path><path d="M4 21h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"></path></svg>
                            </span>
                            <span class="home-feature-status">PLANNED</span>
                            <h3>Best-selling dishes</h3>
                            <p>Spot popular dishes and see what guests are choosing most often.</p>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section class="home-how home-section" id="how-it-works">
            <div class="home-shell home-how-grid">
                <div class="home-how-copy">
                    <p class="home-eyebrow"><span></span> THREE SIMPLE STEPS</p>
                    <h2>From your dishes<br>to a <em>digital menu.</em></h2>
                    <p>Bring your menu online with a straightforward setup your team can keep current.</p>
                    <a class="home-text-link" href="#top">Back to top <span aria-hidden="true">↑</span></a>
                </div>
                <ol class="home-steps">
                    <li><span>01</span><div><h3>Add your menu</h3><p>Bring your categories, dishes, and prices together in one place.</p></div></li>
                    <li><span>02</span><div><h3>Make it yours</h3><p>Present your menu in a clear, attractive format for your guests.</p></div></li>
                    <li><span>03</span><div><h3>Share it with guests</h3><p>Give guests a simple link or QR code to open your menu.</p></div></li>
                </ol>
            </div>
        </section>
    </main>

    <footer class="home-footer">
        <div class="home-shell home-footer-inner">
            <a class="home-brand" href="<?= site_url('/') ?>" aria-label="PlatterPilot home">
                <span class="home-brand-mark">P</span>
                <span class="home-brand-name">PlatterPilot<small>MENU MAKER</small></span>
            </a>
            <p>A simpler way to bring your menu to the table.</p>
            <span class="home-copyright">© <?= date('Y') ?> PlatterPilot</span>
        </div>
    </footer>

    <script>
        const authDialogs = [...document.querySelectorAll('.auth-dialog')];

        function openAuthDialog(name) {
            const dialog = document.querySelector(`#${name}-dialog`);
            if (!dialog) {
                return;
            }

            authDialogs.forEach(openDialog => {
                if (openDialog.open) {
                    openDialog.close();
                }
            });
            dialog.showModal();
            dialog.querySelector('input:not([type="hidden"])')?.focus();
        }

        document.querySelectorAll('[data-open-auth]').forEach(button => {
            button.addEventListener('click', () => openAuthDialog(button.dataset.openAuth));
        });

        document.querySelectorAll('.auth-dialog-close').forEach(button => {
            button.addEventListener('click', () => button.closest('.auth-dialog').close());
        });

        authDialogs.forEach(dialog => {
            dialog.addEventListener('click', event => {
                if (event.target === dialog) {
                    dialog.close();
                }
            });
        });

        document.querySelectorAll('[data-password-toggle]').forEach(button => {
            button.addEventListener('click', () => {
                const password = document.getElementById(button.dataset.passwordToggle);
                const shouldShow = password.type === 'password';
                password.type = shouldShow ? 'text' : 'password';
                button.setAttribute('aria-label', shouldShow ? 'Hide password' : 'Show password');
                button.setAttribute('aria-pressed', String(shouldShow));
            });
        });

        const authFormToOpen = document.body.dataset.authForm;
        if (authFormToOpen === 'login' || authFormToOpen === 'register') {
            openAuthDialog(authFormToOpen);
        }
    </script>
</body>
</html>
