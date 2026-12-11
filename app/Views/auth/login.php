<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Win Katering</title>
    <link rel="stylesheet" href="<?= base_url('css/app.css') ?>">
</head>
<body>
<div class="login-wrap">
    <section class="login-art">
        <h1>Win Katering</h1>
        <p>Sistem informasi penjualan untuk mencatat pesanan, pembayaran, dan laporan katering secara rapi dan terpusat.</p>
    </section>
    <section class="login-box">
        <div class="card">
            <h2>Masuk</h2>
            <p class="muted" style="margin:0 0 18px">Silakan login sesuai peran Anda.</p>
            <?php if (session('success')): ?><div class="alert alert-ok"><?= esc(session('success')) ?></div><?php endif; ?>
            <?php if (session('error')): ?><div class="alert alert-err"><?= esc(session('error')) ?></div><?php endif; ?>
            <?php if (session('errors')): ?>
                <div class="alert alert-err"><ul><?php foreach ((array) session('errors') as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?></ul></div>
            <?php endif; ?>
            <?= form_open('login') ?>
                <div class="field">
                    <label>Peran</label>
                    <?php $peran = old('role', 'karyawan'); ?>
                    <div class="roles">
                        <div><input type="radio" name="role" id="r1" value="karyawan" <?= $peran === 'karyawan' ? 'checked' : '' ?>><label for="r1">Karyawan</label></div>
                        <div><input type="radio" name="role" id="r2" value="pemilik" <?= $peran === 'pemilik' ? 'checked' : '' ?>><label for="r2">Pemilik</label></div>
                    </div>
                </div>
                <div class="field"><label for="username">Username</label><input type="text" id="username" name="username" value="<?= esc(old('username')) ?>" autofocus></div>
                <div class="field"><label for="password">Password</label><input type="password" id="password" name="password"></div>
                <button class="btn btn-p" style="width:100%" type="submit">Login</button>
            <?= form_close() ?>
        </div>
    </section>
</div>
</body>
</html>
