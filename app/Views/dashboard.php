<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<section class="welcome-panel" aria-labelledby="sambutan">
    <div class="welcome-copy">
        <h2 id="sambutan">Halo, <?= esc($mahasiswa['nama']) ?>.</h2>
        <p>Selamat datang di dashboard tugas Pemrograman Berbasis Web 2.</p>
        <a class="btn welcome-button" href="profil">
            Lihat profil <i class="bi bi-arrow-right" aria-hidden="true"></i>
        </a>
    </div>
    <img class="welcome-mark" src="assets/img/logo-kampus.png"
        alt="Logo Institut Widya Pratama" width="106" height="106">
</section>

<section class="dashboard-project" aria-labelledby="proyek-pbw">
    <h2 class="section-title" id="proyek-pbw">Proyek PBW 2</h2>
    <div class="card project-card">
        <div class="d-flex align-items-start gap-3">
            <span class="detail-icon"><i class="bi bi-window-stack" aria-hidden="true"></i></span>
            <div>
                <h3>Dashboard Mahasiswa</h3>
                <p>Dashboard dan Profil Mahasiswa berbagi satu layout AdminLTE.</p>
                <ul class="project-stack list-unstyled mb-0" aria-label="Teknologi">
                    <li>CodeIgniter 4</li>
                    <li>AdminLTE</li>
                    <li>Bootstrap</li>
                </ul>
            </div>
        </div>
        <details class="project-details">
            <summary>
                <span>Lihat detail</span>
                <i class="bi bi-chevron-down" aria-hidden="true"></i>
            </summary>
            <div class="row g-3 project-breakdown">
                <div class="col-md-5">
                    <h4>Rute halaman</h4>
                    <ul class="list-unstyled mb-0">
                        <li><code>/</code> Dashboard</li>
                        <li><code>/profil</code> Profil Mahasiswa</li>
                    </ul>
                </div>
                <div class="col-md-7">
                    <h4>View layout</h4>
                    <p><code>layout/main.php</code> memuat konten halaman dan menyatukan <code>header.php</code>,
                        <code>sidebar.php</code>, <code>topbar.php</code>, dan <code>footer.php</code>.</p>
                </div>
            </div>
        </details>
    </div>
</section>

<?= $this->endSection() ?>
