<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="page-heading"><div><div class="eyebrow">KEAMANAN AKUN</div><h1>Ganti password</h1><p class="muted">Gunakan password baru yang kuat dan tidak digunakan pada akun lain.</p></div></div>
<div class="panel form-panel narrow">
<form method="post" action="<?= site_url('account/password') ?>" class="form-stack">
<?= csrf_field() ?>
<label>Password saat ini<input type="password" name="current_password" required autocomplete="current-password"></label>
<label>Password baru (minimal 10 karakter)<input type="password" name="new_password" required minlength="10" maxlength="72" autocomplete="new-password"></label>
<label>Ulangi password baru<input type="password" name="confirm_password" required minlength="10" maxlength="72" autocomplete="new-password"></label>
<button class="btn btn-primary" type="submit">Simpan password baru</button>
</form>
</div>
<?= $this->endSection() ?>
