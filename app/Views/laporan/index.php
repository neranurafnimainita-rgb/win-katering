<?php
$pemilik = session('role') === 'pemilik';
$f = $f ?? ($l ?? []);
?>
<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="top no-print"><div><h1><?= esc($judul) ?></h1>
    <div class="sub">Pilih jenis dan periode laporan, lalu tampilkan.</div></div>
    <?php if ($pemilik && $l): ?><div class="actions"><button class="btn btn-p" onclick="window.print()">Cetak Laporan</button></div><?php endif; ?></div>
<?php if (! empty($errors)): ?><div class="alert alert-err no-print"><b>Laporan belum dapat ditampilkan:</b>
    <ul><?php foreach ($errors as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<div class="card no-print" style="max-width:680px;margin-bottom:18px">
    <form method="get" action="<?= base_url('laporan') ?>">
        <div class="field"><label for="jenis_laporan">Jenis laporan</label>
            <select id="jenis_laporan" name="jenis_laporan">
                <option value="penjualan" <?= ($f['jenis_laporan'] ?? '') === 'penjualan' ? 'selected' : '' ?>>Laporan Penjualan (pesanan)</option>
                <option value="keuangan" <?= ($f['jenis_laporan'] ?? '') === 'keuangan' ? 'selected' : '' ?>>Laporan Keuangan (pembayaran masuk)</option>
            </select></div>
        <div class="row2">
            <div class="field"><label for="periode_awal">Periode awal</label><input type="date" id="periode_awal" name="periode_awal" value="<?= esc($f['periode_awal'] ?? date('Y-m-01')) ?>"></div>
            <div class="field"><label for="periode_akhir">Periode akhir</label><input type="date" id="periode_akhir" name="periode_akhir" value="<?= esc($f['periode_akhir'] ?? date('Y-m-d')) ?>"></div>
        </div>
        <div class="form-act"><button class="btn btn-p" type="submit">Tampilkan Laporan</button></div>
    </form>
</div>
<?php if ($l): ?>
<div class="card doc"><?= view('laporan/_isi', ['l' => $l, 'data' => $data]) ?>
    <div class="sign"><div>&nbsp;<span>&nbsp;</span></div><div>Pemilik Win Katering<span>&nbsp;</span></div></div></div>
<?php endif; ?>
<?= $this->endSection() ?>
