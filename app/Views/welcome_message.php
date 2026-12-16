<?php
$menu = $menu ?? [];
$initialCart = $initialCart ?? [];
$recentOrders = $recentOrders ?? [];
// echo '<pre>';print_r($recentOrders);exit;
$reviewMessage = $reviewMessage ?? '';
$orderStatusLabels = [1 => 'Pending', 2 => 'Confirmed', 3 => 'Rejected', 4 => 'Delivered'];
$orderStatusClasses = [1 => 'is-pending', 2 => 'is-confirmed', 3 => 'is-rejected', 4 => 'is-delivered'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Browse and order from PlatterPilot's digital restaurant menu.">
    <title>PlatterPilot | Digital Menu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('public/assets/css/digital-menu.css') ?>?v=<?= filemtime(FCPATH . 'public/assets/css/digital-menu.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css">
    <style>
        .bestseller-slider .slick-arrow {
            top: -30px !important;
        }

        .bestseller-slider .slick-arrow::before {
            width: 6px !important;
            height: 6px !important;
        }
    </style>
</head>

<body class="menu-page">
    <?php
    $isPureVegMenu = (int) ($menu['is_pure_veg'] ?? 0) === 1;
    $menuLogo = trim((string) ($menu['menu_logo'] ?? ''));
    $menuLogoUrl = $menuLogo === ''
        ? ''
        : (filter_var($menuLogo, FILTER_VALIDATE_URL) ? $menuLogo : base_url(ltrim($menuLogo, '/')));
    ?>

    <!-- <//?php echo '<pre>';print_r($menu); exit;?> -->

    <header class="menu-header menu-shell">
        <a class="brand" href="<?= site_url('/') ?>" aria-label="PlatterPilot home">
            <?php if ($menuLogoUrl !== '') { ?>
                <img class="brand-logo" src="<?= esc($menuLogoUrl) ?>" alt="<?= esc($menu['menu_name'] ?? 'Menu logo') ?>">
            <?php } else { ?>
                <span class="brand-mark">P</span>
            <?php } ?>
            <span class="brand-name"><strong><?= esc($menu['menu_name'] ?? '') ?></strong><span><?= esc($menu['tag_line'] ?? '') ?></span></span>
        </a>

        <div class="header-actions">
            <label class="search-box" aria-label="Search dishes">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="7"></circle>
                    <path d="m20 20-4-4"></path>
                </svg>
                <input id="dishSearch" type="search" placeholder="Find a dish">
            </label>

            <?php if (!$isPureVegMenu) { ?>
                <div class="filter-toggle" aria-label="Diet filter">
                    <button type="button" class="active" data-filter="all">All</button>
                    <button type="button" data-filter="veg">Veg</button>
                    <button type="button" data-filter="nonveg">Non-veg</button>
                </div>
            <?php } ?>

            <button class="orders-tab" id="orders-button" type="button" aria-label="Your orders" title="Your orders" aria-haspopup="dialog" aria-controls="orders-dialog">
                <i class="fa-solid fa-receipt" aria-hidden="true"></i>
            </button>

            <button class="cart-button" id="cart-button" type="button" aria-label="Open cart" aria-haspopup="dialog" aria-controls="cart-dialog">
                <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="9" cy="20" r="1"></circle>
                    <circle cx="18" cy="20" r="1"></circle>
                    <path d="M3 4h2l2.4 10.5a2 2 0 0 0 2 1.5h7.7a2 2 0 0 0 2-1.6L20.4 7H6"></path>
                </svg>
                <span class="cart-count">0</span>
            </button>
        </div>
    </header>

    <main class="menu-shell">
        <?php
        $bannerImage = trim((string) ($menu['banner_img'] ?? ''));
        $bannerImageUrl = '';
        if ($bannerImage !== '') {
            $bannerImageUrl = filter_var($bannerImage, FILTER_VALIDATE_URL)
                ? $bannerImage
                : base_url(ltrim($bannerImage, '/'));
        }
        ?>

        <?php if ((int) ($menu['banner_active'] ?? 0) === 1) { ?>
            <section class="hero-strip" aria-labelledby="menu-heading">
                <div class="hero-copy">
                    <div class="eyebrow"><span class="eyebrow-dot"></span> <?= esc($menu['banner_desc_1'] ?? '') ?></div>
                    <h1 id="menu-heading"><?= esc($menu['banner_desc_2'] ?? '') ?><br><em><?= esc($menu['banner_desc_3'] ?? '') ?></em></h1>
                    <p><?= esc($menu['banner_desc_4'] ?? '') ?></p>
                </div>
                <div class="hero-image" role="img" aria-label="<?= esc($menu['menu_name'] ?? 'Menu banner') ?>" <?php if ($bannerImageUrl !== '') { ?>style="background-image: linear-gradient(90deg, #2d2924 0, rgba(45, 41, 36, .12) 38%), url('<?= esc($bannerImageUrl) ?>')" <?php } ?>></div>
            </section>
        <?php } ?>

        <section class="menu-section" id="bestsellers">
            <!-- <div class="category-row" aria-label="Menu categories">
                <button class="category-pill active" type="button">All dishes</button>
                <button class="category-pill" type="button">Pizza</button>
                <button class="category-pill" type="button">Burgers</button>
                <button class="category-pill" type="button">Asian</button>
                <button class="category-pill" type="button">Desserts</button>
                <button class="category-pill" type="button">Drinks</button>
            </div> -->

            <?php if (isset($bestsellers) && !empty($bestsellers)) { ?>
                <div class="section-heading">
                    <div class="section-title">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="m12 2 2.8 6.1 6.7.7-5 4.5 1.4 6.6-5.9-3.4-5.9 3.4 1.4-6.6-5-4.5 6.7-.7L12 2Z"></path>
                        </svg>
                        <h2>Bestsellers</h2>
                        <span class="item-count"><?= count($bestsellers) ?></span>
                    </div>
                    <!-- <a class="view-all" href="#all-menu">View all →</a> -->
                </div>


                <div class="food-grid bestseller-slider" id="all-menu">

                    <?php foreach ($bestsellers as $item) { ?>
                        <?php $dietType = $isPureVegMenu ? 'veg' : ((int) $item['is_nonveg'] === 1 ? 'nonveg' : 'veg'); ?>
                        <?php
                        $productImage = (string) ($item['product_image'] ?? '');
                        $productImageUrl = $productImage === ''
                            ? ''
                            : (preg_match('#^https?://#i', $productImage) ? $productImage : base_url(ltrim($productImage, '/')));
                        ?>
                        <article class="food-card" data-product-id="<?= esc((string) $item['id']) ?>" data-diet="<?= $dietType ?>" data-name="<?= esc(mb_strtolower($item['product_name'], 'UTF-8')) ?>" data-description="<?= esc($item['product_description'] ?? '') ?>" data-price="<?= esc((string) $item['product_price']) ?>" data-image="<?= esc($productImageUrl) ?>">
                            <div class="food-photo">
                                <?php if ($productImageUrl !== '') { ?><img src="<?= esc($productImageUrl) ?>" alt="<?= esc($item['product_name']) ?>"><?php } else { ?><span class="food-photo-empty" aria-label="<?= esc($item['product_name']) ?>">P</span><?php } ?>

                                <?php if ($dietType === 'nonveg') { ?>
                                    <span class="diet-badge nonveg" title="Non-vegetarian"></span>
                                <?php } else { ?>
                                    <span class="diet-badge veg" title="Vegetarian"></span>
                                <?php } ?>

                            </div>
                            <div class="food-info">
                                <h3><?= esc(mb_convert_case(mb_strtolower($item['product_name'], 'UTF-8'), MB_CASE_TITLE, 'UTF-8')) ?></h3>
                                <div class="food-meta"><span class="price">₹ <?= $item['product_price'] ?></span><button style="display:none" class="add-btn" type="button">ADD <span>+</span></button></div>
                            </div>
                        </article>
                    <?php } ?>

                    <!-- <article class="food-card" data-diet="veg" data-name="kung pao">
                        <div class="food-photo">
                            <img src="https://images.unsplash.com/photo-1525755662778-989d0524087e?auto=format&amp;fit=crop&amp;w=700&amp;q=85" alt="Kung Pao bowl">
                            <span class="diet-badge veg" title="Vegetarian"></span>
                        </div>
                        <div class="food-info">
                            <h3>Kung Pao</h3>
                            <div class="food-meta"><span class="price"><small>from </small>₹465</span><button class="add-btn" type="button">ADD <span>+</span></button></div>
                        </div>
                    </article>

                    <article class="food-card" data-diet="nonveg" data-name="double deck burger">
                        <div class="food-photo">
                            <img src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&amp;fit=crop&amp;w=700&amp;q=85" alt="Double Deck Burger">
                            <span class="diet-badge nonveg" title="Non-vegetarian"></span>
                        </div>
                        <div class="food-info">
                            <h3>Double Deck</h3>
                            <div class="food-meta"><span class="price"><small>from </small>₹395</span><button class="add-btn" type="button">ADD <span>+</span></button></div>
                        </div>
                    </article>

                    <article class="food-card" data-diet="nonveg" data-name="crispy fried fish">
                        <div class="food-photo">
                            <img src="https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&amp;fit=crop&amp;w=700&amp;q=85" alt="Crispy Fried Fish">
                            <span class="diet-badge nonveg" title="Non-vegetarian"></span>
                        </div>
                        <div class="food-info">
                            <h3>Crispy Fried Fish</h3>
                            <div class="food-meta"><span class="price">₹725</span><button class="add-btn" type="button">ADD <span>+</span></button></div>
                        </div>
                    </article>

                    <article class="food-card" data-diet="veg" data-name="margherita pizza">
                        <div class="food-photo">
                            <img src="https://images.unsplash.com/photo-1579751626657-72bc17010498?auto=format&amp;fit=crop&amp;w=700&amp;q=85" alt="Margherita Pizza">
                            <span class="diet-badge veg" title="Vegetarian"></span>
                        </div>
                        <div class="food-info">
                            <h3>Margherita Pizza</h3>
                            <div class="food-meta"><span class="price">₹545</span><button class="add-btn" type="button">ADD <span>+</span></button></div>
                        </div>
                    </article>

                    <article class="food-card" data-diet="veg" data-name="naan lag">
                        <div class="food-photo">
                            <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?auto=format&amp;fit=crop&amp;w=700&amp;q=85" alt="Naan Lag Pizza">
                            <span class="diet-badge veg" title="Vegetarian"></span>
                        </div>
                        <div class="food-info">
                            <h3>Naan Lag</h3>
                            <div class="food-meta"><span class="price">₹495</span><button class="add-btn" type="button">ADD <span>+</span></button></div>
                        </div>
                    </article>

                    <article class="food-card" data-diet="veg" data-name="garden pasta">
                        <div class="food-photo">
                            <img src="https://images.unsplash.com/photo-1473093295043-cdd812d0e601?auto=format&amp;fit=crop&amp;w=700&amp;q=85" alt="Garden Pasta">
                            <span class="diet-badge veg" title="Vegetarian"></span>
                        </div>
                        <div class="food-info">
                            <h3>Garden Pasta</h3>
                            <div class="food-meta"><span class="price">₹425</span><button class="add-btn" type="button">ADD <span>+</span></button></div>
                        </div>
                    </article> -->
                </div>
            <?php } ?>
        </section>

        <?php if (isset($categories) && !empty($categories)) { ?>
            <section class="menu-accordions" id="menu-categories" aria-label="Menu categories">
                <?php foreach (array_values($categories) as $index => $item) { ?>
                    <article class="menu-accordion open" id="menu-category-<?= $index ?>">
                        <button class="accordion-header" type="button" aria-expanded="true"><span class="accordion-title"><span><?= esc(mb_convert_case(mb_strtolower($item['name'], 'UTF-8'), MB_CASE_TITLE, 'UTF-8')) ?></span><small><?= count($item['products']) ?> <?= count($item['products']) == 1 ? 'item' : 'items' ?></small></span><span class="accordion-toggle">⌃</span></button>
                        <div class="accordion-content">
                            <?php foreach ($item['products'] as $product) {
                                $description = $product['product_description'] ?? '';
                                $descriptionIsLong = mb_strlen($description, 'UTF-8') > 50;
                                $shortDescription = $descriptionIsLong
                                    ? mb_substr($description, 0, 50, 'UTF-8') . '...'
                                    : $description;
                                $dietType = $isPureVegMenu ? 'veg' : ((int) $product['is_nonveg'] === 1 ? 'nonveg' : 'veg');
                            ?>
                                <?php
                                $productImage = (string) ($product['product_image'] ?? '');
                                $productImageUrl = $productImage === ''
                                    ? ''
                                    : (preg_match('#^https?://#i', $productImage) ? $productImage : base_url(ltrim($productImage, '/')));
                                ?>
                                <div class="accordion-item" data-product-id="<?= esc((string) $product['id']) ?>" data-diet="<?= $dietType ?>" data-price="<?= esc((string) ($product['product_price'] ?? '')) ?>" data-description="<?= esc($description) ?>" data-image="<?= esc($productImageUrl) ?>">
                                    <div>
                                        <?php if ($dietType === 'nonveg') { ?>
                                            <span class="diet-badge nonveg" title="Non-vegetarian"></span>
                                        <?php } else { ?>
                                            <span class="diet-badge veg" title="Vegetarian"></span>
                                        <?php } ?>
                                        <h3><?= esc(mb_convert_case(mb_strtolower($product['name'], 'UTF-8'), MB_CASE_TITLE, 'UTF-8')) ?></h3>
                                        <?php if ($product['product_price'] !== null && $product['product_price'] !== '') { ?>
                                            <span class="price">₹ <?= esc((string) $product['product_price']) ?></span>
                                        <?php } ?>
                                        <!-- <button class="customisable" type="button">Customisable</button> -->
                                        <p>
                                            <?= esc($shortDescription) ?>
                                            <?php if ($descriptionIsLong) { ?>
                                                <button class="product-show-more" type="button" aria-label="Show full details for <?= esc($product['name']) ?>">Show more</button>
                                            <?php } ?>
                                        </p>
                                    </div>
                                    <div class="accordion-item-image"><?php if ($productImageUrl !== '') { ?><img src="<?= esc($productImageUrl) ?>" alt="<?= esc($product['name']) ?>"><?php } else { ?><span class="accordion-item-image-empty" aria-label="<?= esc($product['name']) ?>">P</span><?php } ?>
                                        <!-- <button style="display:none" class="add-btn" type="button">ADD <span>+</span></button> -->
                                    </div>
                                </div>
                            <?php } ?>
                            <!-- <div class="accordion-item">
                                <div><span class="diet-badge veg"></span>
                                    <h3>Margherita Pizza</h3>
                                    <p>A timeless classic with tomato, basil &amp; fresh mozzarella.</p>
                                </div>
                                <div class="accordion-item-image"><img src="https://images.unsplash.com/photo-1579751626657-72bc17010498?auto=format&amp;fit=crop&amp;w=350&amp;q=85" alt="Margherita Pizza"><button class="add-btn" type="button">ADD <span>+</span></button></div>
                            </div>
                            <div class="accordion-item">
                                <div><span class="diet-badge veg"></span>
                                    <h3>Roast Chicken Pizza</h3>
                                    <p>Roasted chicken, peppers and melted cheese.</p>
                                </div>
                                <div class="accordion-item-image"><img src="https://images.unsplash.com/photo-1574071318508-1cdbab80d002?auto=format&amp;fit=crop&amp;w=350&amp;q=85" alt="Roast Chicken Pizza"><button class="add-btn" type="button">ADD <span>+</span></button></div>
                            </div> -->
                        </div>
                    </article>
                <?php } ?>
                <!-- <article class="menu-accordion"><button class="accordion-header" type="button" aria-expanded="false"><span class="accordion-title"><span>Burgers</span><small>5 items</small></span><span class="accordion-toggle">⌄</span></button>
                    <div class="accordion-content">
                        <div class="accordion-item">
                            <div><span class="diet-badge nonveg"></span>
                                <h3>Double Deck</h3>
                                <p>Two juicy patties, cheese and house sauce.</p>
                            </div>
                            <div class="accordion-item-image"><img src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&amp;fit=crop&amp;w=350&amp;q=85" alt="Double Deck Burger"><button class="add-btn" type="button">ADD <span>+</span></button></div>
                        </div>
                    </div>
                </article>
                <article class="menu-accordion"><button class="accordion-header" type="button" aria-expanded="false"><span class="accordion-title"><span>Asian</span><small>6 items</small></span><span class="accordion-toggle">⌄</span></button>
                    <div class="accordion-content">
                        <div class="accordion-item">
                            <div><span class="diet-badge veg"></span>
                                <h3>Kung Pao</h3>
                                <p>Crunchy vegetables tossed in a bold chilli sauce.</p>
                            </div>
                            <div class="accordion-item-image"><img src="https://images.unsplash.com/photo-1525755662778-989d0524087e?auto=format&amp;fit=crop&amp;w=350&amp;q=85" alt="Kung Pao"><button class="add-btn" type="button">ADD <span>+</span></button></div>
                        </div>
                    </div>
                </article>
                <article class="menu-accordion"><button class="accordion-header" type="button" aria-expanded="false"><span class="accordion-title"><span>Desserts</span><small>4 items</small></span><span class="accordion-toggle">⌄</span></button>
                    <div class="accordion-content">
                        <div class="accordion-item">
                            <div><span class="diet-badge veg"></span>
                                <h3>Chocolate Cloud</h3>
                                <p>Dark chocolate mousse with caramelised nuts.</p>
                            </div>
                            <div class="accordion-item-image"><img src="https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&amp;fit=crop&amp;w=350&amp;q=85" alt="Chocolate dessert"><button class="add-btn" type="button">ADD <span>+</span></button></div>
                        </div>
                    </div>
                </article> -->
            </section>
        <?php } ?>

    </main>

    <footer class="menu-footer" aria-label="Footer">
        <p>Made with <span class="footer-heart" aria-label="love">♥</span> by <strong>PlatterPilot</strong></p>
    </footer>

    <?php if (!empty($categories)) { ?>
        <div class="fixed-menu-actions">
            <form class="fixed-waiter-form" action="<?= site_url((string) ($menu['id'] ?? 0) . '/call-waiter') ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="table_no" value="<?= esc((string) ($tableNo ?? 0)) ?>">
                <button class="fixed-waiter-button" type="submit" aria-label="Call a waiter">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                    <span class="waiter-button-label">Waiter</span>
                    <span class="waiter-button-cooldown" hidden><i aria-hidden="true"></i><span class="waiter-countdown">2:00</span></span>
                </button>
            </form>
            <button class="fixed-menu-button" id="menu-jump-button" type="button" aria-label="Open menu sections" aria-haspopup="dialog" aria-controls="menu-jump-dialog">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"></path>
                </svg>
                <span>Menu</span>
            </button>
        </div>

        <dialog class="menu-jump-dialog" id="menu-jump-dialog" aria-labelledby="menu-jump-title">
            <div class="menu-jump-header">
                <h2 id="menu-jump-title">Jump to section</h2>
                <button class="menu-jump-close" type="button" aria-label="Close menu sections">Close</button>
            </div>
            <nav class="menu-jump-list" aria-label="Menu sections">
                <?php foreach (array_values($categories) as $index => $item) { ?>
                    <a href="#menu-category-<?= $index ?>" data-menu-category="<?= $index ?>"><?= esc(mb_convert_case(mb_strtolower($item['name'], 'UTF-8'), MB_CASE_TITLE, 'UTF-8')) ?></a>
                <?php } ?>
            </nav>
        </dialog>
    <?php } ?>

    <dialog class="product-dialog" id="product-dialog" aria-labelledby="product-dialog-name">
        <div class="product-dialog-scroll">
            <div class="product-dialog-image">
                <img id="product-dialog-image" src="" alt="">
                <span class="diet-badge" id="product-dialog-diet"></span>
                <button class="product-dialog-close" type="button" aria-label="Close product details">×</button>
            </div>
            <div class="product-dialog-details">
                <h2 id="product-dialog-name"></h2>
                <p class="product-dialog-price" id="product-dialog-price"></p>
                <p class="product-dialog-description" id="product-dialog-description"></p>
            </div>
        </div>
        <div class="product-dialog-actions">
            <div class="product-quantity">
                <button id="product-quantity-decrease" type="button" aria-label="Decrease quantity">−</button>
                <output id="product-quantity">1</output>
                <button id="product-quantity-increase" type="button" aria-label="Increase quantity">+</button>
            </div>
            <button class="product-add-button" id="product-add-button" type="button">Add item</button>
        </div>
    </dialog>

    <dialog class="orders-dialog" id="orders-dialog" aria-labelledby="orders-dialog-title">
        <div class="orders-dialog-header">
            <div>
                <h2 id="orders-dialog-title">Order History</h2>
                <p class="orders-dialog-subtitle">Your orders from last 24hrs.</p>
            </div>
            <button class="cart-dialog-close" type="button" aria-label="Close order history"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
        </div>
        <div class="orders-dialog-body">
            <?php if ($recentOrders === []) { ?>
                <p class="orders-empty">No orders in the last 24 hours.</p>
            <?php } else { ?>
                <ul class="recent-orders-list">
                    <?php foreach (array_reverse($recentOrders) as $order) { ?>
                        <li class="recent-order">
                            <?php $orderStatus = (int) ($order['order_status'] ?? 0); ?>
                            <div class="recent-order-heading" style="margin-bottom:8px;">
                                <strong>Order #<?= esc((string) ($order['order_id'] ?? '')) ?></strong>
                                <span class="recent-order-status <?= esc($orderStatusClasses[$orderStatus] ?? 'is-unknown') ?>"><?= esc($orderStatusLabels[$orderStatus] ?? 'Unknown') ?></span>
                                <time datetime="<?= esc(date(DATE_ATOM, strtotime((string) ($order['created_at'] ?? 'now')))) ?>"><?= esc(date('d M, H:i', strtotime((string) ($order['created_at'] ?? 'now')))) ?></time>
                            </div>
                            <!-- <p class="recent-order-menu"><//?= esc((string) ($order['menu_name'] ?? 'Menu')) ?></p> -->
                            <ul class="recent-order-items">
                                <?php foreach (($order['items'] ?? []) as $item) { ?>
                                    <li><span><?= esc((string) ($item['quantity'] ?? 0)) ?> × <?= esc((string) ($item['name'] ?? 'Item')) ?></span><strong>₹<?= esc(number_format((float) ($item['price'] ?? 0) * (int) ($item['quantity'] ?? 0), 2)) ?></strong></li>
                                <?php } ?>
                            </ul>
                            <div class="recent-order-total"><span>Total</span><strong>₹<?= esc(number_format((float) ($order['total'] ?? 0), 2)) ?></strong></div>

                            <?php if ($orderStatus === 4 && empty($order['reviewed'])) { ?>
                                <div style="margin-top:8px;display:flex;justify-content:center;"><button class="review-order-button" type="button" data-review-order="<?= esc((string) ($order['order_id'] ?? '')) ?>"><small>Write a review</small></button></div>
                            <?php } ?>
                            <?php if ($orderStatus === 4 && isset($order['reviewed']) && $order['reviewed'] == 1) { ?>
                                <div style="margin-top:8px;display:flex;justify-content:center;"><button class="review-order-button" type="button" data-review-order="<?= esc((string) ($order['order_id'] ?? '')) ?>"><small>Review already submitted</small></button></div>
                            <?php } ?>

                        </li>
                    <?php } ?>
                </ul>
            <?php } ?>
        </div>
    </dialog>

    <dialog class="review-dialog" id="review-dialog" aria-labelledby="review-dialog-title">
        <form class="review-dialog-form" action="<?= site_url((string) ($menu['id'] ?? 0) . '/reviews') ?>" method="post">
            <?= csrf_field() ?>
            <input id="review-order-id" type="hidden" name="order_id" value="">
            <div class="review-dialog-heading">
                <h2 id="review-dialog-title">Rate your order</h2>
                <button class="cart-dialog-close" id="review-dialog-close" type="button" aria-label="Close review form"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
            </div>
            <fieldset class="review-rating">
                <legend>Your rating</legend>
                <div class="review-stars">
                    <?php for ($starValue = 1; $starValue <= 5; $starValue++) { ?>
                        <span class="review-star">
                            <input id="review-star-<?= $starValue ?>" type="radio" name="stars" value="<?= $starValue ?>" required>
                            <label for="review-star-<?= $starValue ?>" data-star-value="<?= $starValue ?>" aria-label="<?= $starValue ?> <?= $starValue === 1 ? 'star' : 'stars' ?>" title="<?= $starValue ?> <?= $starValue === 1 ? 'star' : 'stars' ?>">★</label>
                        </span>
                    <?php } ?>
                </div>
            </fieldset>
            <div class="review-description-fields" id="review-description-fields" hidden>
                <label class="review-description-label" for="review-description">Comments <span>Optional</span></label>
                <textarea id="review-description" name="description" maxlength="2000" rows="4" placeholder="Tell us about your experience"></textarea>
            </div>
            <button class="review-submit-button" type="submit">Continue</button>
        </form>
    </dialog>

    <dialog class="cart-dialog" id="cart-dialog" aria-labelledby="cart-dialog-title">
        <div class="cart-dialog-header">
            <div>
                <!-- <p class="cart-dialog-eyebrow">YOUR ORDER</p> -->
                <h2 id="cart-dialog-title">My cart</h2>
            </div>
            <button class="cart-dialog-close" type="button" aria-label="Close cart"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
        </div>
        <div class="cart-dialog-body">
            <div class="cart-empty" id="cart-empty">
                <div class="cart-empty-art" aria-hidden="true">
                    <span class="cart-empty-ring"></span>
                    <i class="fa-solid fa-basket-shopping"></i>
                    <i class="fa-solid fa-leaf cart-empty-leaf"></i>
                </div>
                <h3>Your cart is empty</h3>
                <p>Add something delicious to get started.</p>
            </div>
            <ul class="cart-items" id="cart-items"></ul>
        </div>
        <form class="cart-dialog-footer" action="<?= site_url((string) ($menu['id'] ?? 0) . '/orders') ?>" method="post">
            <?= csrf_field() ?>
            <div class="cart-checkout-fields">
                <label><span>Name</span><input type="text" name="customer_name" maxlength="50" autocomplete="name" placeholder="" pattern="[^0-9]+" title="" required></label>
                <label><span>Mobile number</span><input type="tel" name="customer_no" maxlength="10" inputmode="numeric" autocomplete="tel" placeholder="" pattern="[0-9]{10}" title="Enter exactly 10 digits" required></label>
            </div>
            <div class="cart-dialog-total" id="cart-dialog-total"><span>Total</span><strong id="cart-total">₹0</strong></div>
            <button class="cart-place-order" type="submit" id="cart-place-order" disabled>Place order</button>
            <button class="cart-back-button" type="button" id="cart-back-button" hidden>Back to menu</button>
        </form>
    </dialog>

    <div class="toast" role="status" aria-live="polite">Added to your cart</div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.bestseller-slider').slick({
                slidesToShow: 4,
                slidesToScroll: 1,
                arrows: true,
                dots: false,
                infinite: true,
                adaptiveHeight: false,
                responsive: [{
                        breakpoint: 900,
                        settings: {
                            slidesToShow: 3
                        }
                    },
                    {
                        breakpoint: 700,
                        settings: {
                            slidesToShow: 2
                        }
                    },
                    {
                        breakpoint: 420,
                        settings: {
                            slidesToShow: 1.35,
                            arrows: false
                        }
                    }
                ]
            });
        });

        const cards = [...document.querySelectorAll('.food-card')];
        const bestsellerSlider = $('.bestseller-slider');
        const bestsellerSection = document.querySelector('#bestsellers');
        const bestsellerCount = document.querySelector('.item-count');
        const menuProducts = [...document.querySelectorAll('.accordion-item[data-diet]')];
        const menuCategories = [...document.querySelectorAll('.menu-accordion')];
        const filterButtons = [...document.querySelectorAll('.filter-toggle button')];
        const searchInput = document.querySelector('#dishSearch');
        const cartCounts = [...document.querySelectorAll('.cart-count')];
        const toast = document.querySelector('.toast');
        const reviewMessage = <?= json_encode((string) $reviewMessage, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        if (reviewMessage) {
            toast.textContent = reviewMessage;
            toast.classList.add('show');
            window.setTimeout(() => toast.classList.remove('show'), 3000);
        }
        const waiterForm = document.querySelector('.fixed-waiter-form');
        const waiterButton = waiterForm?.querySelector('button[type="submit"]');
        const waiterLabel = waiterButton?.querySelector('.waiter-button-label');
        const waiterCooldownDisplay = waiterButton?.querySelector('.waiter-button-cooldown');
        const waiterCountdown = waiterButton?.querySelector('.waiter-countdown');
        const cartButton = document.querySelector('#cart-button');
        const cartDialog = document.querySelector('#cart-dialog');
        const ordersButton = document.querySelector('#orders-button');
        const ordersDialog = document.querySelector('#orders-dialog');
        const reviewDialog = document.querySelector('#review-dialog');
        const reviewOrderId = document.querySelector('#review-order-id');
        const reviewStarInputs = [...document.querySelectorAll('.review-star input')];
        const reviewDescriptionFields = document.querySelector('#review-description-fields');
        const reviewDescription = document.querySelector('#review-description');
        let cartScrollPosition = 0;
        const cartItemsElement = document.querySelector('#cart-items');
        const cartEmptyElement = document.querySelector('#cart-empty');
        const cartTotalElement = document.querySelector('#cart-total');
        const cartPlaceOrderButton = document.querySelector('#cart-place-order');
        const cartCheckoutFields = document.querySelector('.cart-checkout-fields');
        const cartDialogTotal = document.querySelector('#cart-dialog-total');
        const cartBackButton = document.querySelector('#cart-back-button');
        const customerNameInput = document.querySelector('input[name="customer_name"]');
        const customerNoInput = document.querySelector('input[name="customer_no"]');

        customerNameInput?.addEventListener('input', () => {
            customerNameInput.value = customerNameInput.value.replace(/[0-9]/g, '');
        });
        customerNoInput?.addEventListener('input', () => {
            customerNoInput.value = customerNoInput.value.replace(/[^0-9]/g, '');
        });

        let waiterCooldownEndsAt = 0;
        let waiterCooldownTimer = null;
        const updateWaiterCooldown = () => {
            const remainingSeconds = Math.max(0, Math.ceil((waiterCooldownEndsAt - Date.now()) / 1000));
            if (remainingSeconds === 0) {
                window.clearInterval(waiterCooldownTimer);
                waiterCooldownTimer = null;
                waiterButton.disabled = false;
                waiterLabel.hidden = false;
                waiterCooldownDisplay.hidden = true;
                waiterButton.setAttribute('aria-label', 'Call a waiter');
                return;
            }

            const minutes = Math.floor(remainingSeconds / 60);
            const seconds = String(remainingSeconds % 60).padStart(2, '0');
            waiterCountdown.textContent = `${minutes}:${seconds}`;
            waiterButton.setAttribute('aria-label', `Wait ${minutes}:${seconds} before calling again`);
        };
        const startWaiterCooldown = (seconds = 120) => {
            if (!waiterButton || !waiterLabel || !waiterCooldownDisplay || !waiterCountdown) return;
            waiterCooldownEndsAt = Date.now() + Math.max(1, Number(seconds) || 120) * 1000;
            waiterButton.disabled = true;
            waiterLabel.hidden = true;
            waiterCooldownDisplay.hidden = false;
            updateWaiterCooldown();
            window.clearInterval(waiterCooldownTimer);
            waiterCooldownTimer = window.setInterval(updateWaiterCooldown, 1000);
        };

        if (waiterButton) {
            const initialWaiterCooldown = <?= (int) ($waiterCooldownSeconds ?? 0) ?>;
            if (initialWaiterCooldown > 0) startWaiterCooldown(initialWaiterCooldown);
        }

        waiterForm?.addEventListener('submit', async event => {
            event.preventDefault();
            if (!waiterButton || waiterButton.disabled) return;
            startWaiterCooldown(120);
            let result = null;

            try {
                const response = await fetch(waiterForm.action, {
                    method: 'POST',
                    body: new FormData(waiterForm),
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                });
                result = await response.json();
                if (response.status === 429 && result.retryAfter) startWaiterCooldown(result.retryAfter);
                if (!response.ok || !result.success) {
                    throw new Error(result.message || 'Could not send the waiter request. Please try again.');
                }

                toast.textContent = result.message || 'Someone will assist you shortly!';
                toast.classList.add('show');
                window.setTimeout(() => toast.classList.remove('show'), 2500);

                const csrfInput = waiterForm.querySelector('input[name^="csrf_"]');
                if (csrfInput && result.csrfHash) csrfInput.value = result.csrfHash;
            } catch (error) {
                toast.textContent = error.message || 'Could not send the waiter request. Please try again.';
                toast.classList.add('show');
                window.setTimeout(() => toast.classList.remove('show'), 2500);
            } finally {
                const csrfInput = waiterForm.querySelector('input[name^="csrf_"]');
                if (csrfInput && result && result.csrfHash) csrfInput.value = result.csrfHash;
            }
        });

        let cartItems = <?= json_encode(array_map(static fn($item) => [
                            'id' => (int) ($item['id'] ?? 0),
                            'name' => (string) ($item['name'] ?? ''),
                            'price' => (float) ($item['price'] ?? 0),
                            'quantity' => (int) ($item['quantity'] ?? 0),
                            'is_takeaway' => (int) ($item['is_takeaway'] ?? 0),
                            'image' => (string) ($item['image'] ?? ''),
                        ], $initialCart), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        const cartMenuId = <?= (int) ($menu['id'] ?? 0) ?>;
        const csrfName = document.querySelector('#cart-dialog input[name^="csrf_"]')?.name;
        const csrfValue = document.querySelector('#cart-dialog input[name^="csrf_"]')?.value;

        function applyFilters() {
            const active = document.querySelector('.filter-toggle button.active')?.dataset.filter || 'all';
            const query = searchInput.value.trim().toLowerCase();
            bestsellerSection?.classList.toggle('hidden', query.length > 0);
            const matchesBestSellerFilters = function() {
                return active === 'all' || this.dataset.diet === active;
            };
            const matchingBestsellerCount = cards.filter(card => matchesBestSellerFilters.call(card)).length;

            if (bestsellerCount) {
                bestsellerCount.textContent = matchingBestsellerCount;
            }

            if (bestsellerSlider.hasClass('slick-initialized')) {
                bestsellerSlider.slick('slickUnfilter');
                if (active !== 'all') {
                    bestsellerSlider.slick('slickFilter', matchesBestSellerFilters);
                }
            } else {
                cards.forEach(card => {
                    card.classList.toggle('hidden', !matchesBestSellerFilters.call(card));
                });
            }

            menuProducts.forEach(product => {
                const dietMatch = active === 'all' || product.dataset.diet === active;
                const productName = product.querySelector('h3')?.textContent.trim().toLowerCase() || '';
                const searchMatch = !query || productName.includes(query);
                product.classList.toggle('hidden', !(dietMatch && searchMatch));
            });

            menuCategories.forEach(category => {
                const visibleProductCount = category.querySelectorAll('.accordion-item[data-diet]:not(.hidden)').length;
                category.classList.toggle('hidden', visibleProductCount === 0);

                const countLabel = category.querySelector('.accordion-title small');
                if (countLabel) {
                    countLabel.textContent = `${visibleProductCount} ${visibleProductCount === 1 ? 'item' : 'items'}`;
                }
            });
        }

        filterButtons.forEach(button => button.addEventListener('click', () => {
            filterButtons.forEach(item => item.classList.remove('active'));
            button.classList.add('active');
            applyFilters();
        }));
        searchInput.addEventListener('input', applyFilters);

        const productDialog = document.querySelector('#product-dialog');
        const productDialogImage = document.querySelector('#product-dialog-image');
        const productDialogName = document.querySelector('#product-dialog-name');
        const productDialogPrice = document.querySelector('#product-dialog-price');
        const productDialogDescription = document.querySelector('#product-dialog-description');
        const productDialogDiet = document.querySelector('#product-dialog-diet');
        const productQuantity = document.querySelector('#product-quantity');
        const productAddButton = document.querySelector('#product-add-button');
        let selectedProductPrice = null;
        let selectedProductQuantity = 1;

        function formatProductPrice(amount) {
            return `₹${new Intl.NumberFormat('en-IN', { maximumFractionDigits: 2 }).format(amount)}`;
        }

        function updateProductAddButton() {
            productQuantity.textContent = selectedProductQuantity;
            productAddButton.textContent = selectedProductPrice === null ?
                'Add item' :
                `Add item - ${formatProductPrice(selectedProductPrice * selectedProductQuantity)}`;
        }

        document.addEventListener('click', event => {
            const showMoreButton = event.target.closest('.product-show-more');
            const product = showMoreButton?.closest('.accordion-item[data-diet]') ||
                event.target.closest('.food-card, .accordion-item[data-diet]');
            if (!product || (event.target.closest('button') && !showMoreButton)) {
                return;
            }

            const name = product.querySelector('h3')?.textContent.trim() || '';
            const description = product.dataset.description || product.querySelector('p')?.textContent.trim() || '';
            const priceText = product.querySelector('.price')?.textContent.trim() || '';
            const rawPrice = product.dataset.price || priceText.replace(/[^\d.]/g, '');
            const parsedPrice = Number.parseFloat(rawPrice);
            const image = product.querySelector('img');
            const selectedImage = product.dataset.image || image?.src || '';

            productDialogName.textContent = name;
            productDialogPrice.textContent = priceText;
            productDialogPrice.hidden = !priceText;
            productDialogDescription.textContent = description;
            productDialogDescription.hidden = !description;
            productDialogImage.src = image?.src || '';
            productDialogImage.alt = name;
            productDialogDiet.className = `diet-badge ${product.dataset.diet}`;
            productDialog.dataset.productId = product.dataset.productId || '';
            productDialog.dataset.productImage = selectedImage;
            selectedProductPrice = Number.isFinite(parsedPrice) ? parsedPrice : null;
            selectedProductQuantity = 1;
            updateProductAddButton();
            productDialog.showModal();
        });

        productDialog.querySelector('.product-dialog-close').addEventListener('click', () => productDialog.close());
        productDialog.addEventListener('click', event => {
            if (event.target === productDialog) {
                productDialog.close();
            }
        });
        document.querySelector('#product-quantity-decrease').addEventListener('click', () => {
            selectedProductQuantity = Math.max(1, selectedProductQuantity - 1);
            updateProductAddButton();
        });
        document.querySelector('#product-quantity-increase').addEventListener('click', () => {
            selectedProductQuantity = Math.min(10, selectedProductQuantity + 1);
            updateProductAddButton();
        });
        async function syncCartItem(productId, quantity) {
            if (!productId) return false;
            const body = new FormData();
            body.append('product_id', String(productId));
            body.append('quantity', String(quantity));
            const selectedItem = cartItems.find(item => Number(item.id) === Number(productId));
            body.append('is_takeaway', selectedItem?.is_takeaway === 1 ? '1' : '0');
            if (csrfName) body.append(csrfName, csrfValue);

            try {
                const response = await fetch(`<?= site_url((string) ($menu['id'] ?? 0)) ?>/cart/update`, {
                    method: 'POST',
                    body,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                });
                const result = await response.json();
                if (!response.ok || !result.success) throw new Error(result.message || 'Could not update cart.');
                return true;
            } catch (error) {
                toast.textContent = error.message || 'Could not update cart.';
                toast.classList.add('show');
                setTimeout(() => toast.classList.remove('show'), 1400);
                return false;
            }
        }

        function addCartItem(name, price, quantity = 1, productId = null, image = '') {
            if (!productId) {
                toast.textContent = 'Could not add this item.';
                toast.classList.add('show');
                setTimeout(() => toast.classList.remove('show'), 1400);
                return;
            }

            quantity = Math.min(10, Math.max(1, Number(quantity) || 1));
            const existingItem = cartItems.find(item => Number(item.id) === Number(productId));
            if (existingItem) {
                existingItem.quantity = Math.min(10, existingItem.quantity + quantity);
                if (image) existingItem.image = image;
            } else {
                cartItems.push({
                    id: productId,
                    name,
                    price,
                    quantity,
                    is_takeaway: 0,
                    image
                });
            }
            renderCart();
            if (productId) {
                const body = new FormData();
                body.append('product_id', String(productId));
                body.append('quantity', String(quantity));
                if (csrfName) body.append(csrfName, csrfValue);
                fetch(`<?= site_url((string) ($menu['id'] ?? 0)) ?>/cart/add`, {
                        method: 'POST',
                        body,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                    })
                    .then(response => response.json())
                    .then(result => {
                        if (!result.success || !Array.isArray(result.items)) return;
                        const serverItem = result.items.find(item => Number(item.id) === Number(productId));
                        if (!serverItem) return;
                        const cartItem = cartItems.find(item => Number(item.id) === Number(productId));
                        if (cartItem) {
                            cartItem.image = serverItem.image || cartItem.image;
                            cartItem.is_takeaway = Number(serverItem.is_takeaway ?? cartItem.is_takeaway);
                            renderCart();
                        }
                    })
                    .catch(() => {});
            }
        }

        function renderCart() {
            const itemCount = cartItems.reduce((total, item) => total + item.quantity, 0);
            const cartTotal = cartItems.reduce((total, item) => total + (item.price * item.quantity), 0);

            cartCounts.forEach(count => count.textContent = itemCount);
            cartEmptyElement.hidden = cartItems.length > 0;
            const isEmpty = cartItems.length === 0;
            cartPlaceOrderButton.disabled = isEmpty;
            cartPlaceOrderButton.hidden = isEmpty;
            cartCheckoutFields.hidden = isEmpty;
            cartDialogTotal.hidden = isEmpty;
            cartBackButton.hidden = !isEmpty;
            cartItemsElement.innerHTML = cartItems.map((item, index) => `
                <li class="cart-item">
                    ${item.image ? `<img class="cart-item-image" src="${escapeCartText(item.image)}" alt="${escapeCartText(item.name)}">` : '<span class="cart-item-image cart-item-image-empty" aria-hidden="true">P</span>'}
                    <span class="cart-item-name">${escapeCartText(item.name)}</span>
                    <div class="cart-item-controls">
                        <button type="button" data-cart-action="decrease" data-cart-index="${index}" aria-label="Decrease ${escapeCartText(item.name)} quantity">−</button>
                        <span>${item.quantity}</span>
                        <button type="button" data-cart-action="increase" data-cart-index="${index}" aria-label="Increase ${escapeCartText(item.name)} quantity" ${item.quantity >= 10 ? 'disabled' : ''}>+</button>
                    </div>
                    <strong class="cart-item-price">${formatProductPrice(item.price * item.quantity)}</strong>
                    <label class="cart-item-takeaway">
                        <input type="checkbox" data-cart-takeaway data-cart-index="${index}" ${item.is_takeaway === 1 ? 'checked' : ''}>
                        <span>Takeaway</span>
                    </label>
                </li>
            `).join('');
            cartTotalElement.textContent = formatProductPrice(cartTotal);
        }

        function escapeCartText(value) {
            const element = document.createElement('span');
            element.textContent = value;
            return element.innerHTML;
        }

        renderCart();

        cartDialog.querySelector('form.cart-dialog-footer')?.addEventListener('submit', event => {
            if (cartItems.length === 0) {
                event.preventDefault();
                toast.textContent = 'Your cart is empty.';
                toast.classList.add('show');
                setTimeout(() => toast.classList.remove('show'), 1400);
            }
        });

        cartBackButton.addEventListener('click', () => cartDialog.close());

        cartButton.addEventListener('click', () => {
            cartScrollPosition = window.scrollY;
            document.body.style.setProperty('--cart-scroll-position', `-${cartScrollPosition}px`);
            document.body.classList.add('cart-scroll-locked');
            cartDialog.showModal();
        });
        cartDialog.addEventListener('close', () => {
            document.body.classList.remove('cart-scroll-locked');
            document.body.style.removeProperty('--cart-scroll-position');
            window.scrollTo(0, cartScrollPosition);
        });
        cartDialog.querySelector('.cart-dialog-close')?.addEventListener('click', () => cartDialog.close());
        cartDialog.addEventListener('click', event => {
            if (event.target === cartDialog) cartDialog.close();
        });
        ordersButton?.addEventListener('click', () => ordersDialog.showModal());
        ordersDialog?.querySelector('.cart-dialog-close')?.addEventListener('click', () => ordersDialog.close());
        ordersDialog?.addEventListener('click', event => {
            if (event.target === ordersDialog) ordersDialog.close();
        });
        document.querySelectorAll('[data-review-order]').forEach(button => button.addEventListener('click', () => {
            reviewOrderId.value = button.dataset.reviewOrder || '';
            reviewStarInputs.forEach(input => {
                input.checked = false;
            });
            reviewDescriptionFields.hidden = true;
            reviewDescription.value = '';
            document.querySelectorAll('.review-star label').forEach(label => label.classList.remove('is-active'));
            reviewDialog.showModal();
        }));
        reviewStarInputs.forEach(input => input.addEventListener('change', () => {
            const selectedStars = Number(input.value);
            reviewDescriptionFields.hidden = selectedStars >= 3;
            if (selectedStars >= 3) reviewDescription.value = '';
            document.querySelectorAll('.review-star label').forEach(label => {
                label.classList.toggle('is-active', Number(label.dataset.starValue) <= selectedStars);
            });
        }));
        document.querySelector('#review-dialog-close')?.addEventListener('click', () => reviewDialog.close());
        reviewDialog?.addEventListener('click', event => {
            if (event.target === reviewDialog) reviewDialog.close();
        });
        cartItemsElement.addEventListener('change', async event => {
            const checkbox = event.target.closest('[data-cart-takeaway]');
            if (!checkbox) return;

            const index = Number(checkbox.dataset.cartIndex);
            const item = cartItems[index];
            if (!item) return;

            checkbox.disabled = true;
            item.is_takeaway = checkbox.checked ? 1 : 0;
            const updated = await syncCartItem(item.id, item.quantity);
            if (!updated) {
                item.is_takeaway = checkbox.checked ? 0 : 1;
                checkbox.checked = item.is_takeaway === 1;
            }
            checkbox.disabled = false;
        });

        cartItemsElement.addEventListener('click', async event => {
            const control = event.target.closest('[data-cart-action]');
            if (!control) return;
            const index = Number(control.dataset.cartIndex);
            const item = cartItems[index];
            if (!item) return;

            const action = control.dataset.cartAction;
            const nextQuantity = action === 'increase' ?
                Math.min(10, item.quantity + 1) :
                action === 'remove' ?
                0 :
                item.quantity - 1;

            control.disabled = true;
            const updated = await syncCartItem(item.id, nextQuantity);
            if (!updated) {
                control.disabled = false;
                return;
            }

            if (nextQuantity === 0) {
                cartItems.splice(index, 1);
            } else {
                item.quantity = nextQuantity;
            }
            renderCart();
        });

        productAddButton.addEventListener('click', () => {
            const productId = productDialog.dataset.productId;
            addCartItem(productDialogName.textContent, selectedProductPrice ?? 0, selectedProductQuantity, productId, productDialog.dataset.productImage || productDialogImage.src);
            toast.textContent = `${selectedProductQuantity} ${selectedProductQuantity === 1 ? 'item' : 'items'} added to your cart`;
            toast.classList.add('show');
            setTimeout(() => toast.classList.remove('show'), 1400);
            productDialog.close();
        });

        document.querySelectorAll('.add-btn').forEach(button => button.addEventListener('click', () => {
            const product = button.closest('.food-card, .accordion-item[data-diet]');
            const name = product?.querySelector('h3')?.textContent.trim() || 'Item';
            const priceText = product?.querySelector('.price')?.textContent || '';
            const price = Number.parseFloat(product?.dataset.price || priceText.replace(/[^\d.]/g, '')) || 0;
            addCartItem(name, price, 1, product?.dataset.productId || null, product?.dataset.image || product?.querySelector('img')?.src || '');
            button.classList.add('added');
            button.innerHTML = 'ADDED <span>✓</span>';
            toast.classList.add('show');
            setTimeout(() => toast.classList.remove('show'), 1400);
            setTimeout(() => {
                button.classList.remove('added');
                button.innerHTML = 'ADD <span>+</span>';
            }, 1800);
        }));

        document.querySelectorAll('.category-pill').forEach(pill => pill.addEventListener('click', () => {
            document.querySelectorAll('.category-pill').forEach(item => item.classList.remove('active'));
            pill.classList.add('active');
        }));

        // Accordion functionality
        document.querySelectorAll('.accordion-header').forEach(header => {
            header.addEventListener('click', () => {
                const accordion = header.closest('.menu-accordion');
                const isOpen = accordion.classList.contains('open');
                accordion.classList.toggle('open', !isOpen);
                header.setAttribute('aria-expanded', String(!isOpen));
                header.querySelector('.accordion-toggle').textContent = '';
            });
        });

        const menuJumpButton = document.querySelector('#menu-jump-button');
        const menuJumpDialog = document.querySelector('#menu-jump-dialog');

        if (menuJumpButton && menuJumpDialog) {
            const closeMenuJumpButton = menuJumpDialog.querySelector('.menu-jump-close');

            menuJumpButton.addEventListener('click', () => menuJumpDialog.showModal());
            closeMenuJumpButton.addEventListener('click', () => menuJumpDialog.close());
            menuJumpDialog.addEventListener('click', event => {
                if (event.target === menuJumpDialog) {
                    menuJumpDialog.close();
                }
            });
            menuJumpDialog.querySelectorAll('[data-menu-category]').forEach(link => {
                link.addEventListener('click', event => {
                    event.preventDefault();
                    const category = document.querySelector(`#menu-category-${link.dataset.menuCategory}`);
                    menuJumpDialog.close();
                    category?.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                });
            });
        }

        const mobileMenuHeader = document.querySelector('.menu-header');

        function updateMobileFixedHeader() {
            if (!window.matchMedia('(max-width: 700px)').matches) {
                mobileMenuHeader.classList.remove('is-fixed-mobile');
                document.body.classList.remove('mobile-header-fixed');
                return;
            }

            const fixed = window.scrollY > 40;
            mobileMenuHeader.classList.toggle('is-fixed-mobile', fixed);
            document.body.classList.toggle('mobile-header-fixed', fixed);
        }

        window.addEventListener('scroll', updateMobileFixedHeader, {
            passive: true
        });
        window.addEventListener('resize', updateMobileFixedHeader);
        updateMobileFixedHeader();
    </script>
</body>

</html>