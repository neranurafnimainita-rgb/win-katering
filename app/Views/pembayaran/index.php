<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="top"><div><h1>Mencatat Pembayaran</h1><div class="sub">Pilih pesanan yang akan dibayar (DP atau pelunasan). Nota dapat dicetak setelah pembayaran dicatat.</div></div></div>
<div class="card">
    <div class="toolbar">
        <form class="search" method="get" action="<?= base_url('pembayaran') ?>"><input type="text" name="cari" placeholder="Cari no. pesanan / nama / telepon" value="<?= esc($cari) ?>"><button class="btn">Cari</button></form>
        <span class="muted"><?= count($daftar) ?> pesanan</span>
    </div>
    <?php if (! $daftar): ?><div class="empty">Belum ada pesanan.</div><?php else: ?>
    <table><thead><tr><th>No.</th><th>Pelanggan</th><th>Tgl Antar</th><th class="r">Total</th><th class="r">Terbayar</th><th class="r">Sisa</th><th>Pembayaran</th><th class="r">Aksi</th></tr></thead><tbody>
    <?php foreach ($daftar as $p): $sisa = max(0, (float) $p['total_harga'] - (float) $p['terbayar']); ?>
        <tr><td>#<?= $p['id_pesanan'] ?></td>
            <td><b><?= esc($p['nama_pelanggan']) ?></b><div class="muted"><?= esc($p['no_telepon']) ?></div></td>
            <td class="nowrap"><?= tgl_indo($p['tanggal_pengantaran']) ?></td>
            <td class="r nowrap"><?= rupiah($p['total_harga']) ?></td>
            <td class="r nowrap"><?= rupiah($p['terbayar']) ?></td>
            <td class="r nowrap"><?= rupiah($sisa) ?></td>
            <td><?= badge_bayar($p['total_harga'], $p['terbayar']) ?></td>
            <td class="r"><div class="actions" style="justify-content:flex-end">
                <?php if ($sisa > 0): ?><a class="btn btn-s btn-p" href="<?= base_url('pembayaran/bayar/' . $p['id_pesanan']) ?>">Bayar</a><?php endif; ?>
                <a class="btn btn-s" href="<?= base_url('pesanan/detail/' . $p['id_pesanan']) ?>">Riwayat / Nota</a>
            </div></td></tr>
    <?php endforeach; ?></tbody></table><?php endif; ?>
</div>
<?= $this->endSection() ?>
