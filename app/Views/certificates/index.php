<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="page-heading"><div><div class="eyebrow">MANAJEMEN DOKUMEN</div><h1>Data Sertifikat</h1><p class="muted">Data metadata di MySQL, bukti hash di blockchain.</p></div><a class="btn btn-primary" href="<?= site_url('certificates/new') ?>">+ Terbitkan</a></div>
<form method="get" class="search-form"><input type="search" name="q" value="<?= esc($q) ?>" placeholder="Cari kode, nama, atau judul"><button class="btn btn-secondary">Cari</button></form>
<div class="panel"><div class="table-wrap"><table><thead><tr><th>Kode</th><th>Penerima</th><th>Judul</th><th>Tanggal</th><th>Status</th><th></th></tr></thead><tbody><?php if ($certificates): foreach ($certificates as $c): ?><tr><td><a href="<?= site_url('certificates/' . $c['id']) ?>"><?= esc($c['certificate_code']) ?></a></td><td><?= esc($c['recipient_name']) ?></td><td><?= esc($c['certificate_title']) ?></td><td><?= esc($c['issue_date']) ?></td><td><span class="pill pill-<?= esc($c['status']) ?>"><?= esc($c['status']) ?></span></td><td><a href="<?= site_url('certificates/' . $c['id']) ?>">Detail</a></td></tr><?php endforeach; else: ?><tr><td colspan="6" class="empty">Tidak ada data.</td></tr><?php endif; ?></tbody></table></div></div>
<div class="pager"><?= $pager->links() ?></div>
<?= $this->endSection() ?>
