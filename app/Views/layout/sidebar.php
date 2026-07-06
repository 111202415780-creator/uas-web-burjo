<div class="sidebar">

    <div class="logo">

        <div class="logo-icon">
            <i class="bi bi-cup-hot-fill"></i>
        </div>

        <h2>BURJO POS</h2>

        <p>Point of Sales System</p>

    </div>

    <div class="menu">

        <a href="<?= site_url('dashboard') ?>" class="<?= uri_string() == 'dashboard' ? 'active' : '' ?>">
            <i class="bi bi-speedometer2"></i>
            <span>Dashboard</span>
        </a>

        <a href="<?= site_url('menu') ?>" class="<?= uri_string() == 'menu' ? 'active' : '' ?>">
            <i class="bi bi-cup-hot"></i>
            <span>Data Menu</span>
        </a>

        <a href="<?= site_url('cart') ?>" class="<?= uri_string() == 'cart' ? 'active' : '' ?>">
            <i class="bi bi-cart3"></i>
            <span>Keranjang</span>
        </a>

        <a href="<?= site_url('checkout') ?>" class="<?= uri_string() == 'checkout' ? 'active' : '' ?>">
            <i class="bi bi-credit-card"></i>
            <span>Checkout</span>
        </a>

        <a href="<?= site_url('pdf') ?>" class="<?= uri_string() == 'pdf' ? 'active' : '' ?>">
            <i class="bi bi-printer"></i>
            <span>Cetak Nota</span>
        </a>

    </div>

    <div class="sidebar-footer">

        <div class="admin-box">

            <img src="https://ui-avatars.com/api/?name=<?= urlencode(session()->get('nama') ?: 'Admin') ?>&background=198754&color=ffffff" alt="Admin">

            <div>

                <strong><?= session()->get('nama') ?: 'Administrator'; ?></strong>

                <small>
                    <i class="bi bi-circle-fill text-success"></i>
                    Online
                </small>

            </div>

        </div>

        <a href="<?= site_url('logout') ?>" class="logout-btn">

            <i class="bi bi-box-arrow-right"></i>

            Logout

        </a>

    </div>

</div>