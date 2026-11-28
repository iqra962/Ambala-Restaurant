<?php
/**
 * ---------------------------------------------------------------------
 * HEADER INCLUDE (includes/header.php)
 * Sticky navigation with mega menu, mobile drawer, cart/profile icons.
 * Included at the top of every public page, right after <body>.
 * Expects config/app.php to already be loaded by the calling page.
 * ---------------------------------------------------------------------
 */

// Determine active page for nav highlighting
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$cartCount   = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0;
?>
<!-- ============================ SITE HEADER ============================ -->
<header class="site-header" id="siteHeader">
    <div class="container site-header__inner">

        <!-- Logo -->
        <a href="/index.php" class="site-header__logo">
            <img src="/assets/images/logo.png" alt="Ambala Restaurant logo" class="site-header__logo-img">
        </a>

        <!-- Desktop Navigation -->
        <nav class="site-nav" aria-label="Primary navigation">
            <ul class="site-nav__list">
                <li><a href="/index.php" class="site-nav__link <?= $currentPage === 'index' ? 'is-active' : '' ?>">Home</a></li>

                <!-- Mega Menu Trigger: Food Categories -->
                <li class="has-mega-menu">
                    <a href="/menu/index.php" class="site-nav__link <?= $currentPage === 'index' && dirname($_SERVER['PHP_SELF']) === '/menu' ? 'is-active' : '' ?>">Menu</a>
                    <div class="mega-menu">
                        <a href="/menu/index.php?category=breakfast" class="mega-menu__item"><i class="fa-solid fa-mug-hot"></i> Breakfast</a>
                        <a href="/menu/index.php?category=lunch" class="mega-menu__item"><i class="fa-solid fa-bowl-food"></i> Lunch</a>
                        <a href="/menu/index.php?category=dinner" class="mega-menu__item"><i class="fa-solid fa-utensils"></i> Dinner</a>
                        <a href="/menu/index.php?category=bbq" class="mega-menu__item"><i class="fa-solid fa-fire"></i> BBQ</a>
                        <a href="/menu/index.php?category=chinese" class="mega-menu__item"><i class="fa-solid fa-bowl-rice"></i> Chinese</a>
                        <a href="/menu/index.php?category=biryani" class="mega-menu__item"><i class="fa-solid fa-drumstick-bite"></i> Biryani</a>
                        <a href="/menu/index.php?category=fast-food" class="mega-menu__item"><i class="fa-solid fa-burger"></i> Fast Food</a>
                        <a href="/menu/index.php?category=desserts" class="mega-menu__item"><i class="fa-solid fa-ice-cream"></i> Desserts</a>
                        <a href="/menu/index.php?category=drinks" class="mega-menu__item"><i class="fa-solid fa-martini-glass"></i> Drinks</a>
                    </div>
                </li>

                <li><a href="/pages/about/index.php" class="site-nav__link">About</a></li>
                <li><a href="/reservation/index.php" class="site-nav__link">Reservations</a></li>
                <li><a href="/gallery/index.php" class="site-nav__link">Gallery</a></li>
                <li><a href="/pages/contact/index.php" class="site-nav__link">Contact</a></li>
            </ul>
        </nav>

        <!-- Header Actions -->
        <div class="site-header__actions">
            <button class="header-icon-btn desktop-only" id="searchToggle" aria-label="Search">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>

            <a href="/cart/index.php" class="header-icon-btn" aria-label="Cart">
                <i class="fa-solid fa-cart-shopping"></i>
                <?php if ($cartCount > 0): ?>
                    <span class="header-icon-btn__badge"><?= (int) $cartCount ?></span>
                <?php endif; ?>
            </a>

            <a href="<?= isUserLoggedIn() ? '/user/dashboard.php' : '/login/index.php' ?>" class="header-icon-btn desktop-only" aria-label="Account">
                <i class="fa-solid fa-user"></i>
            </a>

            <a href="/reservation/index.php" class="btn btn--primary btn--sm desktop-only">Reserve Table</a>
            <a href="/menu/index.php" class="btn btn--dark btn--sm desktop-only">Order Now</a>

            <!-- Mobile Hamburger -->
            <button class="hamburger" id="hamburgerBtn" aria-label="Toggle menu" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>

    <!-- Expandable Search Bar (desktop) -->
    <div class="container">
        <form action="/menu/index.php" method="GET" class="search-bar" id="headerSearchBar" style="display:none; margin-top: var(--space-sm);" role="search">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="search" name="search" placeholder="Search our signature dishes...">
        </form>
    </div>
</header>

<!-- Mobile Nav Drawer -->
<div class="mobile-nav-overlay" id="mobileNavOverlay"></div>
<nav class="mobile-nav" id="mobileNav" aria-label="Mobile navigation">
    <a href="/index.php" class="mobile-nav__link">Home</a>
    <a href="/menu/index.php" class="mobile-nav__link">Menu</a>
    <a href="/pages/about/index.php" class="mobile-nav__link">About</a>
    <a href="/reservation/index.php" class="mobile-nav__link">Reservations</a>
    <a href="/gallery/index.php" class="mobile-nav__link">Gallery</a>
    <a href="/pages/contact/index.php" class="mobile-nav__link">Contact</a>
    <a href="<?= isUserLoggedIn() ? '/user/dashboard.php' : '/login/index.php' ?>" class="mobile-nav__link">My Account</a>
    <a href="/reservation/index.php" class="btn btn--primary btn--full" style="margin-top: var(--space-md);">Reserve Table</a>
</nav>
<!-- ========================== /SITE HEADER ============================= -->
