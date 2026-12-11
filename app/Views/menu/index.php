<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="top" style="justify-content:flex-end">
    <a class="btn btn-p" href="<?= base_url('menu/tambah') ?>">+ Tambah Menu</a></div>
<div class="card">
    <div class="toolbar">
        <form class="search" method="get" action="<?= base_url('menu') ?>"><input type="text" name="cari" placeholder="Cari nama / deskripsi" value="<?= esc($cari) ?>"><button class="btn">Cari</button></form>
        <span class="muted"><?= count($daftar) ?> menu</span>
    </div>
    <?php if (! $daftar): ?><div class="empty">Belum ada data menu.</div><?php else: ?>
    <table><thead><tr><th class="c" style="width:50px">No</th><th>Nama Menu</th><th>Deskripsi</th><th class="r">Harga</th><th>Status</th><th class="r">Aksi</th></tr></thead><tbody>
    <?php foreach ($daftar as $i => $m): ?>
        <tr><td class="c"><?= $i + 1 ?></td><td><b><?= esc($m['nama_menu']) ?></b></td><td class="muted"><?= esc($m['kategori']) ?></td>
            <td class="r nowrap"><?= rupiah($m['harga']) ?></td>
            <td><?= badge($m['status_menu'] === 'tersedia' ? 'Tersedia' : 'Habis', $m['status_menu'] === 'tersedia' ? 'hijau' : 'merah') ?></td>
            <td class="r"><div class="actions" style="justify-content:flex-end">
                <a class="btn btn-s" href="<?= base_url('menu/ubah/' . $m['id_menu']) ?>">Ubah</a>
                <?= form_open('menu/hapus/' . $m['id_menu'], ['data-konfirmasi' => 'Hapus menu ' . $m['nama_menu'] . '?']) ?><button class="btn btn-s btn-d">Hapus</button><?= form_close() ?>
            </div></td></tr>
    <?php endforeach; ?></tbody></table><?php endif; ?>
</div>
<?= $this->endSection() ?>
