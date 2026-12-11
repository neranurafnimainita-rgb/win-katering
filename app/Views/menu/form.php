<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?php $v = static fn ($k, $d = '') => old($k, $menu[$k] ?? $d); ?>
<div class="top"><div><h1><?= esc($judul) ?></h1><div class="sub">Lengkapi data menu katering.</div></div></div>
<div class="card" style="max-width:640px">
    <?= form_open($aksi) ?>
        <div class="field"><label for="nama_menu">Nama menu</label><input type="text" id="nama_menu" name="nama_menu" value="<?= esc($v('nama_menu')) ?>"></div>
        <div class="field"><label for="kategori">Deskripsi (isi menu)</label><textarea id="kategori" name="kategori" rows="3" placeholder="mis. nasi putih, megono, acar timun, daging rendang, telur asin"><?= esc($v('kategori')) ?></textarea></div>
        <div class="row2">
            <div class="field"><label for="harga">Harga (Rp)</label><input type="number" id="harga" name="harga" min="1" step="1" value="<?= esc($v('harga') !== '' ? (int) $v('harga') : '') ?>"></div>
            <div class="field"><label for="status_menu">Status menu</label>
            <select id="status_menu" name="status_menu">
                <?php foreach (['tersedia' => 'Tersedia', 'habis' => 'Habis'] as $k => $t): ?><option value="<?= $k ?>" <?= $v('status_menu', 'tersedia') === $k ? 'selected' : '' ?>><?= $t ?></option><?php endforeach; ?>
            </select></div>
        </div>
        <div class="form-act"><button class="btn btn-p" type="submit">Simpan</button><a class="btn" href="<?= base_url('menu') ?>">Batal</a></div>
    <?= form_close() ?>
</div>
<?= $this->endSection() ?>
