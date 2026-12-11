<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="top no-print"><div><h1>Nota Pembayaran</h1></div>
    <div class="actions"><button class="btn btn-p" onclick="window.print()">Cetak Nota</button><a class="btn" href="<?= base_url('pesanan/detail/' . $p['id_pesanan']) ?>">Kembali ke Pesanan</a></div></div>
<div class="card doc">
    <div class="doc-head"><h2>WIN KATERING</h2><p>NOTA PEMBAYARAN</p></div>
    <dl class="kv" style="margin-bottom:16px">
        <dt>No. nota</dt><dd>#<?= $byr['id_pembayaran'] ?></dd><dt>Tanggal bayar</dt><dd><?= tgl_indo($byr['tanggal_bayar']) ?></dd>
        <dt>No. pesanan</dt><dd>#<?= $p['id_pesanan'] ?> (antar <?= tgl_indo($p['tanggal_pengantaran']) ?>)</dd>
        <dt>Pelanggan</dt><dd><?= esc($p['nama_pelanggan']) ?> - <?= esc($p['no_telepon']) ?></dd>
        <dt>Jenis / metode</dt><dd><?= esc($byr['jenis_pembayaran']) ?> / <?= esc(ucfirst($byr['metode_bayar'])) ?></dd>
    </dl>
    <table><thead><tr><th>Menu</th><th class="r">Jumlah</th><th class="r">Subtotal</th></tr></thead><tbody>
        <?php foreach ($items as $it): ?><tr><td><?= esc($it['nama_menu']) ?></td><td class="r"><?= $it['jumlah'] ?></td><td class="r"><?= rupiah($it['subtotal']) ?></td></tr><?php endforeach; ?>
        <tr class="tbl-foot"><td colspan="2" class="r">Total pesanan</td><td class="r"><?= rupiah($p['total_harga']) ?></td></tr></tbody></table>
    <table style="margin-top:14px"><tbody>
        <tr><td>Total tagihan</td><td class="r"><?= rupiah($byr['total_tagihan']) ?></td></tr>
        <tr><td>Jumlah dibayar</td><td class="r"><?= rupiah($byr['jumlah_bayar']) ?></td></tr>
        <tr><td>Kembalian</td><td class="r"><?= rupiah($byr['kembalian']) ?></td></tr>
        <tr><td>Sisa bayar</td><td class="r"><?= rupiah($byr['sisa_bayar']) ?></td></tr>
        <tr class="tbl-foot"><td>Status pembayaran</td><td class="r"><?= $byr['status_pembayaran'] === 'lunas' ? 'LUNAS' : 'DP' ?></td></tr></tbody></table>
    <div class="sign"><div>Pelanggan<span>&nbsp;</span></div><div>Karyawan<span><?= esc($byr['nama_pengguna']) ?></span></div></div>
</div>
<?= $this->endSection() ?>
