<?php
$app_name    = 'Bubble Crumb';
$app_version = '1.1'; // ubah di sini jika ada versi baru (header.php ikut diubah)
?>
<!-- Footer -->
<footer class="app-footer mt-auto">
  <div class="footer-left">
    <img class="footer-logo" src="<?= base_url('assets/img/cpi-logo.png') ?>" alt="CPI">
    <div class="footer-text">
      <span class="footer-brand">PT Charoen Pokphand Indonesia Tbk</span>
      <span class="footer-sub">&copy; <?= date('Y') ?> <b>Industri 4.0 Cikande 2</b></span>
    </div>
  </div>
  <div class="footer-right">
    <span class="footer-app"><?= htmlspecialchars(strtoupper($app_name)) ?></span>
    <span class="footer-version">v <?= htmlspecialchars($app_version) ?></span>
  </div>
</footer>

<script>
    // Ubah teks tanggal YYYY-MM-DD menjadi DD-MM-YYYY
    // di semua tabel DataTables dan semua popup (Detail dll) di seluruh form
  (function ($) {
    var pola = /\b(\d{4})-(\d{2})-(\d{2})\b/g;

    function ubahTanggal(root) {
      var walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT, null);
      var node;
      while ((node = walker.nextNode())) {
        var baru = node.nodeValue.replace(pola, '$3-$2-$1');
        if (baru !== node.nodeValue) {
          node.nodeValue = baru;
        }
      }
    }

        // Setiap tabel selesai digambar (index maupun trash)
    $(document).on('draw.dt', function (e, settings) {
      ubahTanggal(settings.nTable);
    });

        // Setiap popup selesai tampil
    $(document).on('shown.bs.modal', '.modal', function () {
      ubahTanggal(this);
    });
  })(jQuery);
</script>