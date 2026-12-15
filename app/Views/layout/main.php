<?php
$role  = session('role');
$path  = trim(uri_string(), '/');
$mulai = static fn (string $awal) => $path === $awal || str_starts_with($path, $awal . '/');
$nav   = static fn (bool $aktif, string $url, string $label) =>
    '<a href="' . base_url($url) . '" class="' . ($aktif ? 'on' : '') . '">' . $label . '</a>';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($judul ?? 'Win Katering') ?> - Win Katering</title>
    <link rel="stylesheet" href="<?= base_url('css/app.css') ?>">
</head>
<body>
<div class="app">
    <aside class="side">
        <div class="brand"><div class="brand-mark">W</div><div><b>Win Katering</b><small>Sistem Informasi Penjualan</small></div></div>
        <nav class="nav">
            <?= $nav($path === '' || $path === 'dashboard', 'dashboard', 'Dashboard') ?>
            <?php if ($role === 'karyawan'): ?>
                <?= $nav($path === 'pesanan/tambah', 'pesanan/tambah', 'Terima Pesanan') ?>
                <?= $nav($mulai('pesanan') && $path !== 'pesanan/tambah', 'pesanan', 'Data Pesanan') ?>
                <?= $nav($mulai('pembayaran'), 'pembayaran', 'Catat Pembayaran') ?>
                <?= $nav($mulai('menu'), 'menu', 'Data Menu') ?>
            <?php endif; ?>
            <?= $nav($mulai('laporan'), 'laporan', $role === 'pemilik' ? 'Cetak Laporan' : 'Lihat Laporan') ?>
        </nav>
        <div class="side-foot">
            <b><?= esc(session('nama_pengguna')) ?></b><span><?= esc($role) ?></span>
            <?= form_open('logout') ?><button class="btn btn-s" type="submit">Keluar</button><?= form_close() ?>
        </div>
    </aside>
    <main class="main">
        <?php if (session('success')): ?><div class="alert alert-ok"><?= esc(session('success')) ?></div><?php endif; ?>
        <?php if (session('error')): ?><div class="alert alert-err"><?= esc(session('error')) ?></div><?php endif; ?>
        <?php if (session('errors')): ?>
            <div class="alert alert-err"><b>Data belum dapat disimpan:</b>
                <ul><?php foreach ((array) session('errors') as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?></ul>
            </div>
        <?php endif; ?>
        <?= $this->renderSection('content') ?>
    </main>
</div>
<script src="<?= base_url('js/app.js') ?>"></script>
</body>
</html>
