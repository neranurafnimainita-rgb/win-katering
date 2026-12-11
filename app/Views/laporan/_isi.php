<?php /** Isi laporan (dipakai pratinjau dan halaman lihat) */ ?>
<div class="doc-head">
    <h2>WIN KATERING</h2>
    <p><b>LAPORAN <?= strtoupper($l['jenis_laporan']) ?></b></p>
    <p>Periode <?= tgl_indo($l['periode_awal']) ?> s.d. <?= tgl_indo($l['periode_akhir']) ?></p>
</div>
<?php if (! $data['baris']): ?><div class="empty">Tidak ada data pada periode ini.</div><?php elseif ($l['jenis_laporan'] === 'penjualan'): ?>
    <table><thead><tr><th>No</th><th>Tgl Pesan</th><th>No. Pesanan</th><th>Pelanggan</th><th>Status</th><th class="r">Total</th></tr></thead><tbody>
    <?php foreach ($data['baris'] as $i => $b): ?>
        <tr><td><?= $i + 1 ?></td><td class="nowrap"><?= tgl_indo($b['tanggal_pesan']) ?></td><td>#<?= $b['id_pesanan'] ?></td><td><?= esc($b['nama_pelanggan']) ?></td><td><?= ucfirst($b['status_pesanan']) ?></td><td class="r nowrap"><?= rupiah($b['total_harga']) ?></td></tr>
    <?php endforeach; ?>
    <tr class="tbl-foot"><td colspan="5" class="r">Total penjualan (<?= $data['jumlah'] ?> pesanan)</td><td class="r"><?= rupiah($data['total']) ?></td></tr></tbody></table>
    <h3 style="margin:22px 0 8px;font-size:15px">Rekap Menu Terjual</h3>
    <table><thead><tr><th>Menu</th><th class="r">Jumlah</th><th class="r">Nilai</th></tr></thead><tbody>
    <?php foreach ($data['rekap'] as $r): ?><tr><td><?= esc($r['nama_menu']) ?></td><td class="r"><?= (int) $r['jumlah'] ?></td><td class="r"><?= rupiah($r['subtotal']) ?></td></tr><?php endforeach; ?></tbody></table>
<?php else: ?>
    <table><thead><tr><th>No</th><th>Tanggal</th><th>No. Pesanan</th><th>Pelanggan</th><th>Jenis</th><th>Metode</th><th class="r">Diterima</th></tr></thead><tbody>
    <?php foreach ($data['baris'] as $i => $b): ?>
        <tr><td><?= $i + 1 ?></td><td class="nowrap"><?= tgl_indo($b['tanggal_bayar']) ?></td><td>#<?= $b['id_pesanan'] ?></td><td><?= esc($b['nama_pelanggan']) ?></td><td><?= esc($b['jenis_pembayaran']) ?></td><td><?= esc(ucfirst($b['metode_bayar'])) ?></td><td class="r nowrap"><?= rupiah($b['jumlah_bayar'] - $b['kembalian']) ?></td></tr>
    <?php endforeach; ?>
    <tr class="tbl-foot"><td colspan="6" class="r">Total pemasukan (<?= $data['jumlah'] ?> transaksi)</td><td class="r"><?= rupiah($data['total']) ?></td></tr></tbody></table>
<?php endif; ?>
