<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="card">
    <div class="toolbar">
        <form class="search" method="get" action="<?= base_url('pesanan') ?>"><input type="text" name="cari" placeholder="Cari no. pesanan / nama / telepon" value="<?= esc($cari) ?>"><button class="btn">Cari</button></form>
        <span class="muted"><?= count($daftar) ?> pesanan</span>
    </div>
    <?php if (! $daftar): ?><div class="empty">Belum ada pesanan.</div><?php else: ?>
    <table><thead><tr><th>No.</th><th>Pelanggan</th><th>Tgl Pesan</th><th>Tgl Antar</th><th class="r">Total</th><th>Pembayaran</th><th>Status</th><th class="r">Aksi</th></tr></thead><tbody>
    <?php foreach ($daftar as $p): ?>
        <tr><td>#<?= $p['id_pesanan'] ?></td>
            <td><b><?= esc($p['nama_pelanggan']) ?></b><div class="muted"><?= esc($p['no_telepon']) ?></div></td>
            <td class="nowrap"><?= tgl_indo($p['tanggal_pesan']) ?></td><td class="nowrap"><?= tgl_indo($p['tanggal_pengantaran']) ?></td>
            <td class="r nowrap"><?= rupiah($p['total_harga']) ?></td>
            <td><?= badge_bayar($p['total_harga'], $p['terbayar']) ?></td>
            <td><?= badge_pesanan($p['status_pesanan']) ?></td>
            <td class="r"><div class="actions" style="justify-content:flex-end">
                <a class="btn btn-s" href="<?= base_url('pesanan/detail/' . $p['id_pesanan']) ?>">Detail</a>
                <a class="btn btn-s" href="<?= base_url('pesanan/ubah/' . $p['id_pesanan']) ?>">Ubah</a>
                <?= form_open('pesanan/hapus/' . $p['id_pesanan'], ['data-konfirmasi' => 'Hapus pesanan #' . $p['id_pesanan'] . ' beserta pembayarannya?']) ?><button class="btn btn-s btn-d">Hapus</button><?= form_close() ?>
            </div></td></tr>
    <?php endforeach; ?></tbody></table><?php endif; ?>
</div>
<?= $this->endSection() ?>
