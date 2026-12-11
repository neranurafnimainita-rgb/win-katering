<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="grid g4" style="margin-bottom:18px">
    <div class="stat acc"><small>Pesanan diproses</small><b><?= $jumlah['diproses'] ?></b></div>
    <div class="stat"><small>Sedang diantar</small><b><?= $jumlah['diantar'] ?></b></div>
    <div class="stat"><small>Pesanan selesai</small><b><?= $jumlah['selesai'] ?></b></div>
    <div class="stat"><small>Menu tersedia / habis</small><b><?= $menuTersedia ?> / <?= $menuHabis ?></b></div>
</div>
<div class="card">
    <h2>Jadwal pengantaran terdekat</h2>
    <?php if (! $antar): ?><div class="empty">Tidak ada pesanan yang perlu diantar.</div><?php else: ?>
    <table><thead><tr><th>No.</th><th>Pelanggan</th><th>Alamat</th><th>Tgl Antar</th><th>Status</th><th></th></tr></thead><tbody>
    <?php foreach ($antar as $a): ?>
        <tr><td>#<?= $a['id_pesanan'] ?></td><td><?= esc($a['nama_pelanggan']) ?></td><td class="muted"><?= esc($a['alamat']) ?></td>
            <td class="nowrap"><?= tgl_indo($a['tanggal_pengantaran']) ?></td><td><?= badge_pesanan($a['status_pesanan']) ?></td>
            <td class="r"><a class="btn btn-s" href="<?= base_url('pesanan/detail/' . $a['id_pesanan']) ?>">Detail</a></td></tr>
    <?php endforeach; ?></tbody></table><?php endif; ?>
</div>
<?= $this->endSection() ?>
