<aside class="app-sidebar" data-bs-theme="dark" id="navigasi-utama">
    <div class="sidebar-brand">
        <a href="./" class="brand-link">
            <img class="brand-mark" src="assets/img/logo-kampus.png" alt="" width="42" height="42">
            <span class="brand-text">
                Tugas CI4
                <small class="campus-name">Institut Widya Pratama</small>
            </span>
        </a>
    </div>
    <div class="sidebar-wrapper">
        <nav class="sidebar-navigation" aria-label="Navigasi utama">
            <ul class="nav sidebar-menu flex-column">
                <li class="nav-item">
                    <a href="./" class="nav-link<?= $halaman === 'dashboard' ? ' active' : '' ?>"
                        <?= $halaman === 'dashboard' ? 'aria-current="page"' : '' ?>>
                        <i class="nav-icon bi bi-grid" aria-hidden="true"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="profil" class="nav-link<?= $halaman === 'profil' ? ' active' : '' ?>"
                        <?= $halaman === 'profil' ? 'aria-current="page"' : '' ?>>
                        <i class="nav-icon bi bi-person-vcard" aria-hidden="true"></i>
                        <span>Profil Mahasiswa</span>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>
