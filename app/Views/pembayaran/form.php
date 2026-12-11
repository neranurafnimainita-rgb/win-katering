<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="top"><div><h1><?= esc($judul) ?></h1><div class="sub">Pelanggan: <?= esc($p['nama_pelanggan']) ?> &middot; Antar <?= tgl_indo($p['tanggal_pengantaran']) ?></div></div>
    <a class="btn" href="<?= base_url('pesanan/detail/' . $p['id_pesanan']) ?>">Kembali</a></div>
<div class="grid g2">
    <div class="card"><h2>Form Pembayaran</h2>
        <?= form_open('pembayaran/simpan/' . $p['id_pesanan']) ?>
            <div class="row2">
                <div class="field"><label for="jenis_pembayaran">Jenis pembayaran</label>
                    <select id="jenis_pembayaran" name="jenis_pembayaran">
                        <?php foreach (['DP' => 'DP (uang muka)', 'pelunasan' => 'Pelunasan'] as $k => $t): ?><option value="<?= $k ?>" <?= old('jenis_pembayaran', $p['terbayar'] > 0 ? 'pelunasan' : 'DP') === $k ? 'selected' : '' ?>><?= $t ?></option><?php endforeach; ?>
                    </select></div>
                <div class="field"><label for="metode_bayar">Metode bayar</label>
                    <select id="metode_bayar" name="metode_bayar">
                        <?php foreach (['tunai' => 'Tunai', 'transfer' => 'Transfer', 'qris' => 'QRIS'] as $k => $t): ?><option value="<?= $k ?>" <?= old('metode_bayar') === $k ? 'selected' : '' ?>><?= $t ?></option><?php endforeach; ?>
                    </select></div>
            </div>
            <div class="field"><label for="jumlah_bayar">Jumlah dibayar (Rp)</label>
                <input type="number" id="jumlah_bayar" name="jumlah_bayar" min="1" step="1" data-tagihan="<?= (int) $tagihan ?>" value="<?= esc(old('jumlah_bayar')) ?>">
                <div class="hint">DP dibayar di awal; pelunasan dilakukan saat pesanan diantar.</div></div>
            <div class="calc">
                <div><span>Tagihan saat ini</span><b><?= rupiah($tagihan) ?></b></div>
                <div><span>Sisa bayar</span><b id="pv-sisa">-</b></div>
                <div><span>Kembalian</span><b id="pv-kembali">-</b></div>
                <div class="big"><span>Status pembayaran</span><span id="pv-status">-</span></div>
            </div>
            <div class="form-act"><button class="btn btn-p" type="submit">Simpan Pembayaran</button></div>
        <?= form_close() ?>
    </div>
    <div class="card"><h2>Rincian Pesanan</h2>
        <table><tbody><?php foreach ($items as $it): ?><tr><td><?= esc($it['nama_menu']) ?> &times; <?= $it['jumlah'] ?></td><td class="r"><?= rupiah($it['subtotal']) ?></td></tr><?php endforeach; ?>
            <tr class="tbl-foot"><td>Total pesanan</td><td class="r"><?= rupiah($p['total_harga']) ?></td></tr>
            <tr><td>Sudah dibayar</td><td class="r"><?= rupiah($p['terbayar']) ?></td></tr>
            <tr class="tbl-foot"><td>Sisa tagihan</td><td class="r"><?= rupiah($tagihan) ?></td></tr></tbody></table>
    </div>
</div>
<?= $this->endSection() ?>
