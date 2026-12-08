<footer class="app-footer">
    <div class="content-frame footer-inner">
        <span>&copy; <?= date('Y') ?> <?= esc($mahasiswa['nama']) ?></span>
        <span>CodeIgniter 4 &middot; AdminLTE</span>
    </div>
</footer>
<script src="assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
<script src="assets/js/adminlte.min.js"></script>
<?php if ($halaman === 'profil'): ?>
    <script src="assets/js/profil.js" defer></script>
<?php endif ?>
