<?php
/**
 * ---------------------------------------------------------------------
 * ADMIN SIDEBAR (admin/includes/sidebar.php)
 * Shared navigation for every admin page. Highlights active section
 * based on the current directory name.
 * ---------------------------------------------------------------------
 */
$activeSection = trim(str_replace('/admin', '', dirname($_SERVER['PHP_SELF'])), '/');
if ($activeSection === '') $activeSection = 'dashboard';
?>
<aside class="admin-sidebar" id="adminSidebar">
    <div class="admin-sidebar__logo">
        <img src="/assets/images/logo.png" alt="Ambala Restaurant logo" style="height:40px;width:auto;vertical-align:middle;">
        <small style="font-size:var(--fs-xs); opacity:.6;">Admin</small>
    </div>
    <nav>
        <a href="/admin/index.php" class="admin-nav__link <?= $activeSection === 'dashboard' ? 'is-active' : '' ?>"><i class="fa-solid fa-gauge"></i> Dashboard</a>

        <div class="admin-nav__section-title">Sales</div>
        <a href="/admin/orders/index.php" class="admin-nav__link <?= $activeSection === 'orders' ? 'is-active' : '' ?>"><i class="fa-solid fa-bag-shopping"></i> Orders</a>
        <a href="/admin/reservations/index.php" class="admin-nav__link <?= $activeSection === 'reservations' ? 'is-active' : '' ?>"><i class="fa-solid fa-calendar-check"></i> Reservations</a>
        <a href="/admin/reports/index.php" class="admin-nav__link <?= $activeSection === 'reports' ? 'is-active' : '' ?>"><i class="fa-solid fa-chart-line"></i> Reports</a>

        <div class="admin-nav__section-title">Content</div>
        <a href="/admin/menu-management/index.php" class="admin-nav__link <?= $activeSection === 'menu-management' ? 'is-active' : '' ?>"><i class="fa-solid fa-utensils"></i> Menu Items</a>
        <a href="/admin/categories/index.php" class="admin-nav__link <?= $activeSection === 'categories' ? 'is-active' : '' ?>"><i class="fa-solid fa-layer-group"></i> Categories</a>
        <a href="/admin/gallery/index.php" class="admin-nav__link <?= $activeSection === 'gallery' ? 'is-active' : '' ?>"><i class="fa-solid fa-images"></i> Gallery</a>
        <a href="/admin/blogs/index.php" class="admin-nav__link <?= $activeSection === 'blogs' ? 'is-active' : '' ?>"><i class="fa-solid fa-newspaper"></i> Blogs</a>
        <a href="/admin/reviews/index.php" class="admin-nav__link <?= $activeSection === 'reviews' ? 'is-active' : '' ?>"><i class="fa-solid fa-star"></i> Reviews</a>

        <div class="admin-nav__section-title">Customers</div>
        <a href="/admin/customers/index.php" class="admin-nav__link <?= $activeSection === 'customers' ? 'is-active' : '' ?>"><i class="fa-solid fa-users"></i> Customers</a>

        <div class="admin-nav__section-title">Marketing</div>
        <a href="/admin/coupons/index.php" class="admin-nav__link <?= $activeSection === 'coupons' ? 'is-active' : '' ?>"><i class="fa-solid fa-tag"></i> Coupons</a>
        <a href="/admin/offers/index.php" class="admin-nav__link <?= $activeSection === 'offers' ? 'is-active' : '' ?>"><i class="fa-solid fa-percent"></i> Offers</a>

        <div class="admin-nav__section-title">System</div>
        <a href="/admin/inventory/index.php" class="admin-nav__link <?= $activeSection === 'inventory' ? 'is-active' : '' ?>"><i class="fa-solid fa-boxes-stacked"></i> Inventory</a>
        <a href="/admin/settings/index.php" class="admin-nav__link <?= $activeSection === 'settings' ? 'is-active' : '' ?>"><i class="fa-solid fa-gear"></i> Settings</a>
        <a href="/admin/profile.php" class="admin-nav__link <?= $activeSection === '' && basename($_SERVER['PHP_SELF']) === 'profile.php' ? 'is-active' : '' ?>"><i class="fa-solid fa-user"></i> Profile</a>
        <a href="/admin/logout.php" class="admin-nav__link"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a>
    </nav>
</aside>
