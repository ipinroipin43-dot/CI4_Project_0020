<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<a class="back-link" href="./">
    <i class="bi bi-arrow-left" aria-hidden="true"></i> Kembali ke Dashboard
</a>

<div class="row g-3">
    <div class="col-lg-4">
        <section class="card identity-card h-100" aria-labelledby="nama-profil">
            <div class="id-stage">
                <button type="button" class="id-lanyard" aria-label="Ayunkan kartu ID mahasiswa">
                    <span class="id-badge">
                        <span class="id-campus">Institut Widya Pratama</span>
                        <img src="assets/img/foto-kalung-id.jpeg" width="1280" height="853"
                            alt="Foto bersama pada kartu mahasiswa" draggable="false">
                        <strong id="nama-profil"><?= esc($mahasiswa['nama']) ?></strong>
                        <span><?= esc($mahasiswa['prodi']) ?> · <?= esc($mahasiswa['nim']) ?></span>
                    </span>
                </button>
            </div>
            <section class="profile-about" aria-labelledby="tentang-saya">
                <h3 id="tentang-saya">Tentang Saya</h3>
                <p><?= esc($mahasiswa['tentang']) ?></p>
            </section>
        </section>
    </div>
    <div class="col-lg-8">
        <section class="card biodata-card h-100" aria-labelledby="biodata">
            <h2 class="section-title" id="biodata">Biodata mahasiswa</h2>
            <dl class="mb-0">
                <div class="biodata-row">
                    <dt><span class="detail-icon"><i class="bi bi-person" aria-hidden="true"></i></span>Nama lengkap</dt>
                    <dd><?= esc($mahasiswa['nama']) ?></dd>
                </div>
                <div class="biodata-row">
                    <dt><span class="detail-icon"><i class="bi bi-person-vcard" aria-hidden="true"></i></span>Nomor Induk Mahasiswa</dt>
                    <dd>
                        <div class="nim-actions">
                            <span id="nim-mahasiswa"><?= esc($mahasiswa['nim']) ?></span>
                            <button class="btn copy-nim-button" type="button" id="salin-nim" hidden>
                                <i class="bi bi-copy" aria-hidden="true"></i> Salin NIM
                            </button>
                        </div>
                        <span class="copy-status" id="status-salin-nim" role="status"></span>
                    </dd>
                </div>
                <div class="biodata-row">
                    <dt><span class="detail-icon"><i class="bi bi-mortarboard" aria-hidden="true"></i></span>Program studi</dt>
                    <dd><?= esc($mahasiswa['prodi']) ?></dd>
                </div>
            </dl>
        </section>
    </div>
</div>

<?= $this->endSection() ?>
