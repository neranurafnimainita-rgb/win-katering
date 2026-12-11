<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?php
$v = static fn ($k, $d = '') => old($k, $pesanan[$k] ?? $d);
$opsiMenu = static function (array $menu, $dipilih): string {
    $h = '<option value="">-- Pilih menu --</option>';
    foreach ($menu as $m) {
        $h .= '<option value="' . $m['id_menu'] . '" data-harga="' . (int) $m['harga'] . '" ' . ((string) $dipilih === (string) $m['id_menu'] ? 'selected' : '')
            . '>' . esc($m['nama_menu']) . ' - ' . rupiah($m['harga']) . ($m['status_menu'] === 'habis' ? ' (HABIS)' : '') . '</option>';
    }

    return $h;
};
$baris = static function (array $menu, $idMenu, $jml) use ($opsiMenu): string {
    return '<tr><td><select name="id_menu[]">' . $opsiMenu($menu, $idMenu) . '</select></td>'
        . '<td style="width:110px"><input type="number" name="jumlah[]" min="1" max="5000" value="' . esc($jml) . '"></td>'
        . '<td class="r nowrap sub" style="width:140px">Rp 0</td>'
        . '<td style="width:50px"><button type="button" class="btn btn-s btn-d hapus-baris">&times;</button></td></tr>';
};
?>
<div class="top"><div><h1><?= esc($judul) ?></h1><div class="sub">Karyawan menginput data pelanggan, menu yang dipesan, dan tanggal pengantaran.</div></div></div>
<?= form_open($aksi) ?>
<div class="card">
    <h2>Data Pelanggan</h2>
    <div class="row2">
        <div class="field"><label for="nama_pelanggan">Nama pelanggan</label><input type="text" id="nama_pelanggan" name="nama_pelanggan" value="<?= esc($v('nama_pelanggan')) ?>"></div>
        <div class="field"><label for="no_telepon">No. telepon</label><input type="text" id="no_telepon" name="no_telepon" value="<?= esc($v('no_telepon')) ?>" placeholder="08xxxxxxxxxx"></div>
    </div>
    <div class="field"><label for="alamat">Alamat pengantaran</label><textarea id="alamat" name="alamat" rows="2"><?= esc($v('alamat')) ?></textarea></div>
    <div class="row2">
        <div class="field"><label for="tanggal_pengantaran">Tanggal pengantaran</label><input type="date" id="tanggal_pengantaran" name="tanggal_pengantaran" <?= $pesanan ? '' : 'min="' . date('Y-m-d') . '"' ?> value="<?= esc($v('tanggal_pengantaran')) ?>"></div>
        <?php if ($pesanan): ?>
        <div class="field"><label for="status_pesanan">Status pesanan</label><select id="status_pesanan" name="status_pesanan">
            <?php foreach (['diproses', 'diantar', 'selesai'] as $s): ?><option value="<?= $s ?>" <?= $v('status_pesanan') === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option><?php endforeach; ?>
        </select></div>
        <?php endif; ?>
    </div>
</div>
<div class="card">
    <h2>Menu yang Dipesan</h2>
    <table class="items"><thead><tr><th>Menu</th><th>Jumlah</th><th class="r">Subtotal</th><th></th></tr></thead>
        <tbody id="item-body"><?php foreach ($items as $it) { echo $baris($menu, $it['id_menu'], $it['jumlah']); } ?></tbody></table>
    <template id="item-tpl"><?= $baris($menu, '', 1) ?></template>
    <div style="margin-top:10px"><button type="button" class="btn btn-s" id="btn-tambah">+ Tambah menu</button></div>
    <div class="total-box"><span>Total pesanan</span><b id="total">Rp 0</b></div>
    <p class="hint">Menu yang berstatus HABIS tidak dapat dipesan. Bila ada, sistem akan memberi tahu agar pelanggan ditanya apakah pesanan diganti.</p>
</div>
<div class="form-act"><button class="btn btn-p" type="submit">Simpan Pesanan</button><a class="btn" href="<?= base_url('pesanan') ?>">Batal</a></div>
<?= form_close() ?>
<?= $this->endSection() ?>
