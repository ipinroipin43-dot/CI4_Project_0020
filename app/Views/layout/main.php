<!doctype html>
<html lang="id">
<?= $this->include('layout/header') ?>
<body class="layout-fixed sidebar-expand-lg">
    <div class="app-wrapper">
        <?= $this->include('layout/topbar') ?>
        <?= $this->include('layout/sidebar') ?>
        <main class="app-main" id="konten">
            <div class="app-content-header">
                <div class="content-frame">
                    <h1><?= esc($judul) ?></h1>
                </div>
            </div>
            <div class="app-content">
                <div class="content-frame">
                    <?= $this->renderSection('content') ?>
                </div>
            </div>
        </main>
        <?= $this->include('layout/footer') ?>
    </div>
</body>
</html>
