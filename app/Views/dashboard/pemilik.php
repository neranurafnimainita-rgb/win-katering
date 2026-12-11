<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="top" style="justify-content:flex-end">
    <a class="btn btn-p" href="<?= base_url('laporan') ?>">Cetak Laporan</a></div>
<div class="grid g3" style="margin-bottom:18px">
    <div class="stat acc"><small>Pendapatan bulan ini</small><b><?= rupiah($pendapatanBulanIni) ?></b></div>
    <div class="stat"><small>Pesanan bulan ini</small><b><?= $pesananBulanIni ?></b></div>
    <div class="stat"><small>Pesanan belum lunas</small><b><?= $belumLunas ?></b></div>
</div>
<?= $this->endSection() ?>
