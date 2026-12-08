<header class="app-header navbar navbar-expand">
    <div class="container-fluid content-frame topbar-inner">
        <div class="d-flex align-items-center gap-3">
            <button type="button" class="sidebar-toggle" data-lte-toggle="sidebar"
                aria-label="Buka atau tutup menu navigasi" aria-controls="navigasi-utama">
                <i class="bi bi-list" aria-hidden="true"></i>
            </button>
            <span class="topbar-context d-none d-sm-inline">Pemrograman Berbasis Web 2</span>
            <span class="topbar-context d-sm-none">PBW 2</span>
        </div>
        <a class="topbar-profile" href="profil" aria-label="Profil <?= esc($mahasiswa['nama'], 'attr') ?>">
            <img class="avatar avatar-small" src="<?= esc($mahasiswa['foto'], 'attr') ?>" alt="" width="44" height="44">
            <span class="d-none d-sm-inline"><?= esc($mahasiswa['nama']) ?></span>
        </a>
    </div>
</header>
