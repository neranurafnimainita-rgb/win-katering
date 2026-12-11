<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?php $sisa = max(0, $p['total_harga'] - $p['terbayar']); ?>
<div class="top"><div><h1>Pesanan #<?= $p['id_pesanan'] ?></h1><div class="sub">Diterima <?= tgl_indo($p['tanggal_pesan']) ?> oleh <?= esc($p['nama_pengguna']) ?></div></div>
    <div class="actions">
        <?php if ($sisa > 0): ?><a class="btn btn-p" href="<?= base_url('pembayaran/bayar/' . $p['id_pesanan']) ?>">Catat Pembayaran</a><?php endif; ?>
        <a class="btn" href="<?= base_url('pesanan/ubah/' . $p['id_pesanan']) ?>">Ubah</a>
        <a class="btn" href="<?= base_url('pesanan') ?>">Kembali</a>
    </div></div>
<div class="grid g2">
    <div class="card"><h2>Pelanggan & Pengantaran</h2>
        <dl class="kv"><dt>Nama</dt><dd><?= esc($p['nama_pelanggan']) ?></dd><dt>No. telepon</dt><dd><?= esc($p['no_telepon']) ?></dd>
            <dt>Alamat</dt><dd><?= esc($p['alamat']) ?></dd><dt>Tgl pengantaran</dt><dd><?= tgl_indo($p['tanggal_pengantaran']) ?></dd>
            <dt>Status pesanan</dt><dd><?= badge_pesanan($p['status_pesanan']) ?></dd></dl>
        <?= form_open('pesanan/status/' . $p['id_pesanan'], ['class' => 'search', 'style' => 'margin-top:14px']) ?>
            <select name="status_pesanan" style="max-width:170px"><?php foreach (['diproses', 'diantar', 'selesai'] as $s): ?><option value="<?= $s ?>" <?= $p['status_pesanan'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option><?php endforeach; ?></select>
            <button class="btn btn-s">Perbarui status</button>
        <?= form_close() ?>
    </div>
    <div class="card"><h2>Ringkasan Pembayaran</h2>
        <dl class="kv"><dt>Total pesanan</dt><dd><?= rupiah($p['total_harga']) ?></dd><dt>Sudah dibayar</dt><dd><?= rupiah($p['terbayar']) ?></dd>
            <dt>Sisa tagihan</dt><dd><?= rupiah($sisa) ?></dd><dt>Status</dt><dd><?= badge_bayar($p['total_harga'], $p['terbayar']) ?></dd></dl>
    </div>
</div>
<div class="card"><h2>Rincian Menu</h2>
    <table><thead><tr><th>Menu</th><th class="r">Harga</th><th class="r">Jumlah</th><th class="r">Subtotal</th></tr></thead><tbody>
    <?php foreach ($items as $it): ?><tr><td><?= esc($it['nama_menu']) ?></td><td class="r"><?= rupiah($it['harga']) ?></td><td class="r"><?= $it['jumlah'] ?></td><td class="r"><?= rupiah($it['subtotal']) ?></td></tr><?php endforeach; ?>
    <tr class="tbl-foot"><td colspan="3" class="r">Total</td><td class="r"><?= rupiah($p['total_harga']) ?></td></tr></tbody></table>
</div>
<div class="card"><h2>Riwayat Pembayaran</h2>
    <?php if (! $bayar): ?><div class="empty">Belum ada pembayaran.</div><?php else: ?>
    <table><thead><tr><th>Tanggal</th><th>Jenis</th><th>Metode</th><th class="r">Jumlah Bayar</th><th class="r">Sisa</th><th class="r">Kembalian</th><th>Status</th><th></th></tr></thead><tbody>
    <?php foreach ($bayar as $b): ?>
        <tr><td><?= tgl_indo($b['tanggal_bayar']) ?></td><td><?= esc($b['jenis_pembayaran']) ?></td><td><?= esc(ucfirst($b['metode_bayar'])) ?></td>
            <td class="r"><?= rupiah($b['jumlah_bayar']) ?></td><td class="r"><?= rupiah($b['sisa_bayar']) ?></td><td class="r"><?= rupiah($b['kembalian']) ?></td>
            <td><?= badge($b['status_pembayaran'] === 'lunas' ? 'Lunas' : 'DP', $b['status_pembayaran'] === 'lunas' ? 'hijau' : 'kuning') ?></td>
            <td class="r"><a class="btn btn-s" href="<?= base_url('pembayaran/nota/' . $b['id_pembayaran']) ?>">Nota</a></td></tr>
    <?php endforeach; ?></tbody></table><?php endif; ?>
</div>
<?= $this->endSection() ?>
