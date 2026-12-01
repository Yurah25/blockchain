<?php helper(['url', 'form']); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="CertiChain - Sistem verifikasi keaslian sertifikat digital berbasis blockchain.">
    <title><?= esc($title ?? 'CertiChain') ?> | CertiChain</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body>
    <header class="topbar">
        <div class="container nav-wrap">
            <a class="brand" href="<?= site_url('/') ?>">
                <span class="brand-mark">C</span>
                <span>CertiChain</span>
            </a>

            <nav aria-label="Navigasi utama">
                <a href="<?= site_url('verify') ?>">Verifikasi</a>

                <?php if (session()->get('user_id')): ?>
                    <a href="<?= site_url('dashboard') ?>">Dashboard</a>
                    <a href="<?= site_url('certificates') ?>">Sertifikat</a>
                    <a href="<?= site_url('account/password') ?>">Ganti Password</a>
                    <form method="post" action="<?= site_url('logout') ?>" class="inline-form">
                        <?= csrf_field() ?>
                        <button class="nav-button" type="submit">Keluar</button>
                    </form>
                <?php else: ?>
                    <a href="<?= site_url('login') ?>">Login Admin</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main class="container main-content">
        <?php foreach (['success', 'error'] as $flash): ?>
            <?php if ($message = session()->getFlashdata($flash)): ?>
                <div class="alert <?= $flash === 'success' ? 'alert-success' : 'alert-error' ?>">
                    <?= esc($message) ?>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>

        <?php if ($errors = session()->getFlashdata('errors')): ?>
            <div class="alert alert-error">
                <strong>Periksa input:</strong>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </main>

    <footer class="footer">
        <div class="container">
            CertiChain — verifikasi integritas dokumen dengan SHA-256 dan blockchain lokal.
            <span>Demo akademik, bukan layanan sertifikasi resmi.</span>
        </div>
    </footer>
</body>
</html>
