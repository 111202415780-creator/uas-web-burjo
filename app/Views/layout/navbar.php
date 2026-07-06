<div class="navbar-custom">

    <div class="flex-grow-1">

        <h2 class="page-title">
            Selamat Datang,
            <span class="text-success">
                <?= session()->get('nama') ?: 'Administrator'; ?>
            </span>
        </h2>

        <p class="page-subtitle mb-0">
            Sistem Informasi Kasir Burjo
        </p>

    </div>

    <div class="d-flex align-items-center">

        <div class="text-end me-3">

            <div class="fw-semibold">
                <i class="bi bi-calendar-event"></i>
                <?= date('d F Y') ?>
            </div>

            <small class="text-muted">
                <i class="bi bi-clock"></i>
                <?= date('H:i') ?> WIB
            </small>

        </div>

        <img
        src="https://ui-avatars.com/api/?name=<?= urlencode(session()->get('nama') ?: 'Admin') ?>&background=198754&color=ffffff&size=128"
        class="rounded-circle border border-2 border-success shadow"
        width="50"
        height="50">

    </div>

</div>