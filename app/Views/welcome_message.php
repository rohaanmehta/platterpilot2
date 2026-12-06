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
    <link rel="stylesheet" href="<?= base_url('public/assets/css/digital-menu.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css">
    <style>
        /* .bestseller-slider .slick-arrow:before {
            font-size: 22px !important;
        }

        .bestseller-slider .slick-prev {
            background: #25231f !important;
        } */

            .bestseller-slider .slick-arrow{
                top: -30px !important;
            }

            .bestseller-slider .slick-arrow::before{
                width:6px !important;
                height:6px !important;
            }
    </style>
</head>
<body class="menu-page">
    <header class="menu-header menu-shell">
        <a class="brand" href="<?= site_url('/') ?>" aria-label="PlatterPilot home">
            <span class="brand-mark">P</span>
            <span class="brand-name"><strong>PlatterPilot</strong><span>Fresh. Fast. Delicious.</span></span>
        </a>

        <div class="header-actions">
            <label class="search-box" aria-label="Search dishes">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-4-4"></path></svg>
                <input id="dishSearch" type="search" placeholder="Find a dish">
            </label>

            <div class="filter-toggle" aria-label="Diet filter">
                <button type="button" class="active" data-filter="all">All</button>
                <button type="button" data-filter="veg">Veg</button>
                <button type="button" data-filter="nonveg">Non-veg</button>
            </div>

            <button class="cart-button" type="button" aria-label="Open cart">
                <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="20" r="1"></circle><circle cx="18" cy="20" r="1"></circle><path d="M3 4h2l2.4 10.5a2 2 0 0 0 2 1.5h7.7a2 2 0 0 0 2-1.6L20.4 7H6"></path></svg>
                <span class="cart-count">0</span>
            </button>
        </div>
    </header>

    <main class="menu-shell">
        <section class="hero-strip" aria-labelledby="menu-heading">
            <div class="hero-copy">
                <div class="eyebrow"><span class="eyebrow-dot"></span> Chef's selection</div>
                <h1 id="menu-heading">Good food,<br><em>great mood.</em></h1>
                <p>Discover comforting classics and fresh favourites, prepared with care and delivered at their best.</p>
                <a class="hero-cta" href="#bestsellers">Explore the menu <span style="margin-left:8px">→</span></a>
            </div>
            <div class="hero-image" role="img" aria-label="A table filled with colourful dishes"></div>
        </section>

        <section class="menu-section" id="bestsellers">
            <!-- <div class="category-row" aria-label="Menu categories">
                <button class="category-pill active" type="button">All dishes</button>
                <button class="category-pill" type="button">Pizza</button>
                <button class="category-pill" type="button">Burgers</button>
                <button class="category-pill" type="button">Asian</button>
                <button class="category-pill" type="button">Desserts</button>
                <button class="category-pill" type="button">Drinks</button>
            </div> -->

            <div class="section-heading">
                <div class="section-title">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m12 2 2.8 6.1 6.7.7-5 4.5 1.4 6.6-5.9-3.4-5.9 3.4 1.4-6.6-5-4.5 6.7-.7L12 2Z"></path></svg>
                    <h2>Bestsellers</h2>
                    <span class="item-count">7</span>
                </div>
                <!-- <a class="view-all" href="#all-menu">View all →</a> -->
            </div>

            <div class="food-grid bestseller-slider" id="all-menu">
                <article class="food-card" data-diet="veg" data-name="roast chicken pizza">
                    <div class="food-photo">
                        <img src="https://images.unsplash.com/photo-1574071318508-1cdbab80d002?auto=format&amp;fit=crop&amp;w=700&amp;q=85" alt="Roast Chicken Pizza">
                        <span class="diet-badge veg" title="Vegetarian"></span>
                        <!-- <span class="rating"><span>★</span> 4.8</span> -->
                    </div>
                    <div class="food-info">
                        <h3>Roast Chicken Pizza</h3>
                        <div class="food-meta"><span class="price">₹599</span><button class="add-btn" type="button">ADD <span>+</span></button></div>
                    </div>
                </article>

                <article class="food-card" data-diet="veg" data-name="kung pao">
                    <div class="food-photo">
                        <img src="https://images.unsplash.com/photo-1525755662778-989d0524087e?auto=format&amp;fit=crop&amp;w=700&amp;q=85" alt="Kung Pao bowl">
                        <span class="diet-badge veg" title="Vegetarian"></span>
                        <!-- <span class="rating"><span>★</span> 4.7</span> -->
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
                        <!-- <span class="rating"><span>★</span> 4.9</span> -->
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
                        <!-- <span class="rating"><span>★</span> 4.6</span> -->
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
                        <!-- <span class="rating"><span>★</span> 4.8</span> -->
                    </div>
                    <div class="food-info"><h3>Margherita Pizza</h3><div class="food-meta"><span class="price">₹545</span><button class="add-btn" type="button">ADD <span>+</span></button></div></div>
                </article>

                <article class="food-card" data-diet="veg" data-name="naan lag">
                    <div class="food-photo">
                        <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?auto=format&amp;fit=crop&amp;w=700&amp;q=85" alt="Naan Lag Pizza">
                        <span class="diet-badge veg" title="Vegetarian"></span>
                        <!-- <span class="rating"><span>★</span> 4.7</span> -->
                    </div>
                    <div class="food-info"><h3>Naan Lag</h3><div class="food-meta"><span class="price">₹495</span><button class="add-btn" type="button">ADD <span>+</span></button></div></div>
                </article>

                <article class="food-card" data-diet="veg" data-name="garden pasta">
                    <div class="food-photo">
                        <img src="https://images.unsplash.com/photo-1473093295043-cdd812d0e601?auto=format&amp;fit=crop&amp;w=700&amp;q=85" alt="Garden Pasta">
                        <span class="diet-badge veg" title="Vegetarian"></span>
                        <!-- <span class="rating"><span>★</span> 4.5</span> -->
                    </div>
                    <div class="food-info"><h3>Garden Pasta</h3><div class="food-meta"><span class="price">₹425</span><button class="add-btn" type="button">ADD <span>+</span></button></div></div>
                </article>
            </div>
        </section>

        <section class="menu-accordions" id="menu-categories" aria-label="Menu categories">
            <article class="menu-accordion open">
                <button class="accordion-header" type="button" aria-expanded="true"><span class="accordion-title"><span>Pizza</span><small>7 items</small></span><span class="accordion-toggle">⌃</span></button>
                <div class="accordion-content">
                    <div class="accordion-item"><div><span class="diet-badge veg"></span><h3>Naan Lag</h3><button class="customisable" type="button">Customisable</button><p>Indian-flavoured tandoori naan pizza.</p></div><div class="accordion-item-image"><img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?auto=format&amp;fit=crop&amp;w=350&amp;q=85" alt="Naan Lag"><button class="add-btn" type="button">ADD <span>+</span></button></div></div>
                    <div class="accordion-item"><div><span class="diet-badge veg"></span><h3>Margherita Pizza</h3><p>A timeless classic with tomato, basil &amp; fresh mozzarella.</p></div><div class="accordion-item-image"><img src="https://images.unsplash.com/photo-1579751626657-72bc17010498?auto=format&amp;fit=crop&amp;w=350&amp;q=85" alt="Margherita Pizza"><button class="add-btn" type="button">ADD <span>+</span></button></div></div>
                    <div class="accordion-item"><div><span class="diet-badge veg"></span><h3>Roast Chicken Pizza</h3><p>Roasted chicken, peppers and melted cheese.</p></div><div class="accordion-item-image"><img src="https://images.unsplash.com/photo-1574071318508-1cdbab80d002?auto=format&amp;fit=crop&amp;w=350&amp;q=85" alt="Roast Chicken Pizza"><button class="add-btn" type="button">ADD <span>+</span></button></div></div>
                </div>
            </article>
            <article class="menu-accordion"><button class="accordion-header" type="button" aria-expanded="false"><span class="accordion-title"><span>Burgers</span><small>5 items</small></span><span class="accordion-toggle">⌄</span></button><div class="accordion-content"><div class="accordion-item"><div><span class="diet-badge nonveg"></span><h3>Double Deck</h3><p>Two juicy patties, cheese and house sauce.</p></div><div class="accordion-item-image"><img src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&amp;fit=crop&amp;w=350&amp;q=85" alt="Double Deck Burger"><button class="add-btn" type="button">ADD <span>+</span></button></div></div></div></article>
            <article class="menu-accordion"><button class="accordion-header" type="button" aria-expanded="false"><span class="accordion-title"><span>Asian</span><small>6 items</small></span><span class="accordion-toggle">⌄</span></button><div class="accordion-content"><div class="accordion-item"><div><span class="diet-badge veg"></span><h3>Kung Pao</h3><p>Crunchy vegetables tossed in a bold chilli sauce.</p></div><div class="accordion-item-image"><img src="https://images.unsplash.com/photo-1525755662778-989d0524087e?auto=format&amp;fit=crop&amp;w=350&amp;q=85" alt="Kung Pao"><button class="add-btn" type="button">ADD <span>+</span></button></div></div></div></article>
            <article class="menu-accordion"><button class="accordion-header" type="button" aria-expanded="false"><span class="accordion-title"><span>Desserts</span><small>4 items</small></span><span class="accordion-toggle">⌄</span></button><div class="accordion-content"><div class="accordion-item"><div><span class="diet-badge veg"></span><h3>Chocolate Cloud</h3><p>Dark chocolate mousse with caramelised nuts.</p></div><div class="accordion-item-image"><img src="https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&amp;fit=crop&amp;w=350&amp;q=85" alt="Chocolate dessert"><button class="add-btn" type="button">ADD <span>+</span></button></div></div></div></article>
        </section>
    </main>

    <footer class="menu-footer" aria-label="Footer">
        <p>Made with <span class="footer-heart" aria-label="love">♥</span> by <strong>PlatterPilot</strong></p>
    </footer>

    <a class="fixed-menu-button" href="#menu-categories" aria-label="Open full menu">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"></path></svg>
        <span>Menu</span>
    </a>

    <div class="toast" role="status" aria-live="polite">Added to your cart</div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
    <script>
        $(document).ready(function () {
            $('.bestseller-slider').slick({
                slidesToShow: 4,
                slidesToScroll: 1,
                arrows: true,
                dots: false,
                infinite: true,
                adaptiveHeight: false,
                responsive: [
                    { breakpoint: 900, settings: { slidesToShow: 3 } },
                    { breakpoint: 700, settings: { slidesToShow: 2 } },
                    { breakpoint: 420, settings: { slidesToShow: 1.35, arrows: false } }
                ]
            });
        });

        const cards = [...document.querySelectorAll('.food-card')];
        const filterButtons = [...document.querySelectorAll('.filter-toggle button')];
        const searchInput = document.querySelector('#dishSearch');
        const cartCounts = [...document.querySelectorAll('.cart-count')];
        const toast = document.querySelector('.toast');
        let cart = 0;

        function applyFilters() {
            const active = document.querySelector('.filter-toggle button.active')?.dataset.filter || 'all';
            const query = searchInput.value.trim().toLowerCase();
            cards.forEach(card => {
                const dietMatch = active === 'all' || card.dataset.diet === active;
                const searchMatch = !query || card.dataset.name.includes(query);
                card.classList.toggle('hidden', !(dietMatch && searchMatch));
            });
        }

        filterButtons.forEach(button => button.addEventListener('click', () => {
            filterButtons.forEach(item => item.classList.remove('active'));
            button.classList.add('active');
            applyFilters();
        }));
        searchInput.addEventListener('input', applyFilters);

        document.querySelectorAll('.add-btn').forEach(button => button.addEventListener('click', () => {
            cart += 1;
            cartCounts.forEach(count => count.textContent = cart);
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

        window.addEventListener('scroll', updateMobileFixedHeader, { passive: true });
        window.addEventListener('resize', updateMobileFixedHeader);
        updateMobileFixedHeader();
    </script>
</body>
</html>

