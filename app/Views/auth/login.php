<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="auth-card"><div class="eyebrow">AREA ADMINISTRATOR</div><h1>Masuk ke CertiChain</h1><p class="muted">Gunakan akun admin demo untuk mengelola penerbitan sertifikat.</p>
<form method="post" action="<?= site_url('login') ?>" class="form-stack">
<?= csrf_field() ?>
<label>Email<input type="email" name="email" required value="<?= old('email', 'admin@certichain.local') ?>"></label>
<label>Password<input type="password" name="password" required autocomplete="current-password"></label>
<button class="btn btn-primary" type="submit">Masuk</button>
</form><p class="hint">Akun awal: admin@certichain.local / Admin123! - segera ganti setelah login pertama.</p></div>
<?= $this->endSection() ?>
