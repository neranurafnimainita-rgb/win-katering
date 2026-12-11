(function () {
  var rp = function (n) { return 'Rp ' + Math.round(n).toLocaleString('id-ID'); };

  // ---- Form pesanan: tambah/hapus baris menu + hitung total otomatis
  var body = document.getElementById('item-body');
  if (body) {
    var tpl = document.getElementById('item-tpl');
    var hitung = function () {
      var total = 0;
      body.querySelectorAll('tr').forEach(function (tr) {
        var opt = tr.querySelector('select').selectedOptions[0];
        var harga = opt ? parseFloat(opt.dataset.harga || 0) : 0;
        var jml = parseInt(tr.querySelector('input[type=number]').value || 0, 10);
        var sub = harga * (jml > 0 ? jml : 0);
        tr.querySelector('.sub').textContent = rp(sub);
        total += sub;
      });
      document.getElementById('total').textContent = rp(total);
    };
    var tambah = function () {
      body.appendChild(tpl.content.cloneNode(true));
      hitung();
    };
    document.getElementById('btn-tambah').addEventListener('click', tambah);
    body.addEventListener('input', hitung);
    body.addEventListener('change', hitung);
    body.addEventListener('click', function (e) {
      if (e.target.classList.contains('hapus-baris')) {
        if (body.querySelectorAll('tr').length > 1) { e.target.closest('tr').remove(); hitung(); }
      }
    });
    if (!body.querySelector('tr')) { tambah(); } else { hitung(); }
  }

  // ---- Form pembayaran: pratinjau sisa bayar / kembalian
  var jb = document.getElementById('jumlah_bayar');
  if (jb) {
    var tagihan = parseFloat(jb.dataset.tagihan);
    var upd = function () {
      var v = parseFloat(jb.value || 0);
      document.getElementById('pv-sisa').textContent = rp(Math.max(0, tagihan - v));
      document.getElementById('pv-kembali').textContent = rp(Math.max(0, v - tagihan));
      var st = v >= tagihan ? 'Lunas' : (v > 0 ? 'DP' : '-');
      document.getElementById('pv-status').textContent = st;
    };
    jb.addEventListener('input', upd);
    var jenis = document.getElementById('jenis_pembayaran');
    jenis.addEventListener('change', function () {
      if (jenis.value === 'pelunasan' && !jb.value) { jb.value = tagihan; }
      upd();
    });
    upd();
  }

  // ---- Konfirmasi sebelum menghapus
  document.querySelectorAll('form[data-konfirmasi]').forEach(function (f) {
    f.addEventListener('submit', function (e) {
      if (!confirm(f.dataset.konfirmasi)) { e.preventDefault(); }
    });
  });
})();
