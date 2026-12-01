<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="page-heading"><div><div class="eyebrow">PENERBITAN</div><h1>Terbitkan Sertifikat</h1><p class="muted">PDF akan di-hash dengan SHA-256, lalu hash dan hash kode dicatat ke blockchain.</p></div></div>
<div class="panel form-panel"><form method="post" action="<?= site_url('certificates') ?>" enctype="multipart/form-data" class="form-stack">
<?= csrf_field() ?>
<div class="form-grid"><label>Nama penerima<input name="recipient_name" required maxlength="150" value="<?= old('recipient_name') ?>"></label><label>Judul sertifikat<input name="certificate_title" required maxlength="200" value="<?= old('certificate_title') ?>"></label><label>Nama penerbit / lembaga<input name="issuer_name" required maxlength="150" value="<?= old('issuer_name', 'CertiChain Demo Institute') ?>"></label><label>Tanggal penerbitan<input type="date" name="issue_date" required value="<?= old('issue_date', date('Y-m-d')) ?>"></label></div>
<label>Keterangan<textarea name="description" rows="3"><?= old('description') ?></textarea></label>
<label>File sertifikat (PDF, maksimal 5 MB)<input type="file" name="certificate_pdf" accept="application/pdf,.pdf" required></label>
<div class="notice">Simpan file pada folder private <code>writable/uploads/certificates</code>. File tidak disajikan sebagai URL publik.</div>
<div class="button-row"><button class="btn btn-primary" type="submit">Hash & catat ke blockchain</button><a class="btn btn-secondary" href="<?= site_url('certificates') ?>">Batal</a></div>
</form></div>
<?= $this->endSection() ?>
