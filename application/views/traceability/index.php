<div class="container container-traceability">

	<?php
	$qs = http_build_query(array_filter([
		'nama_produk'   => $nama_produk ?? '',
		'kode_produksi' => $kode_produksi ?? '',
		'tanggal'       => $tanggal ?? ''
	], 'strlen'));
	$suffix = $qs !== '' ? '/search?' . $qs : '';
	?>

	<div class="page-head">
		<div class="page-head-icon"><i class="bx bx-trip"></i></div>
		<div>
			<h1 class="page-title">Traceability<?= $is_audit ? ' (Data Audit)' : '' ?></h1>
			<p class="page-subtitle">Pencarian Data Verifikasi Proses Produksi</p>
		</div>

		<?php if (can_access('can access audit page')): ?>
			<div class="btn-group" role="group">
				<a href="<?= site_url('traceability' . $suffix) ?>" class="btn <?= $is_audit ? 'btn-outline-primary' : 'btn-primary' ?>">Data Aktual</a>
				<a href="<?= site_url('traceability_audit' . $suffix) ?>" class="btn <?= $is_audit ? 'btn-primary' : 'btn-outline-primary' ?>">Data Audit</a>
			</div>
		<?php endif; ?>
	</div>

	<!-- ================= FORM PENCARIAN ================= --> 
	<div class="search-card">
		<form action="<?= site_url($base . '/search') ?>" method="GET">
			<div class="search-grid">

				<div class="form-group">
					<label class="form-label" for="nama_produk">Nama Produk</label>
					<div class="input-icon">
						<i class="bx bx-package"></i>
						<input type="text" id="nama_produk" name="nama_produk" class="form-control"
						value="<?= html_escape($nama_produk ?? '') ?>"
						placeholder="Masukkan nama produk...">
					</div>
				</div>

				<div class="form-group">
					<label class="form-label" for="kode_produksi">Kode Produksi</label>
					<div class="input-icon">
						<i class="bx bx-barcode"></i>
						<input type="text" id="kode_produksi" name="kode_produksi" class="form-control"
						value="<?= html_escape($kode_produksi ?? '') ?>"
						placeholder="Masukkan kode produksi...">
					</div>
				</div>

				<div class="form-group">
					<label class="form-label" for="tanggal">Tanggal</label>
					<div class="input-icon">
						<i class="bx bx-calendar"></i>
						<input type="date" id="tanggal" name="tanggal" class="form-control"
						value="<?= html_escape($tanggal ?? '') ?>">
					</div>
				</div>

				<div class="form-group-actions">
					<div class="tr-actions">
						<button type="submit" class="btn btn-primary"> 
							<i class="bx bx-search"></i> Cari
						</button>
						<a href="<?= site_url($base) ?>" class="btn btn-secondary">Reset</a>
					</div>
				</div>

			</div>
		</form>

		<?php if (!$search_mode): ?>
			<div class="traceability-note">
				<div class="traceability-note-icon"><i class="bx bx-search"></i></div>
				<strong>Catatan Traceability</strong>
				<div>
					Cari berdasarkan <b>kode produksi</b> atau <b>tanggal</b>, atau gabungkan
					<b>nama produk</b>, <b>kode produksi</b>, dan <b>tanggal</b>, untuk melihat seluruh data yang terhubung.
				</div>
				<small>Contoh: Bubble Crumbs PF 23 101 BB0</small>
			</div>
		<?php endif; ?>
	</div>

	<!-- ================= PESAN ERROR ================= -->
	<?php if (!empty($error_message)): ?>
		<div class="alert-error" role="alert">
			<i class="bx bx-error-circle"></i>
			<?= html_escape($error_message) ?>
		</div>
	<?php endif; ?>

	<!-- ================= HASIL ================= -->
	<?php if ($search_mode): ?>
		<div id="traceability-loading">
			<i class="bx bx-loader-alt bx-spin"></i> Memuat data...
		</div>

		<table id="traceabilityTable" class="table">
			<thead style="display:none;">
				<tr><th>Traceability</th></tr>
			</thead>
			<tbody></tbody>
		</table>
	<?php endif; ?>

</div>

<?php if ($search_mode): ?>
	<script>
		$(function () {
			var $loading = $('#traceability-loading');
			var $table = $('#traceabilityTable');

			// Loading tampil setiap kali data diminta: cari, ganti halaman, ubah jumlah data, atau filter
			$table.on('processing.dt', function (e, settings, processing) {
				if (processing) {
					$loading.removeData('err').html('<i class="bx bx-loader-alt bx-spin"></i> Memuat data...').show();
					$table.css('opacity', 0.4);
				} else {
					$table.css('opacity', 1);
					if (!$loading.data('err')) { $loading.hide(); }
				}
			});

			$table.DataTable({
				processing: true,
				serverSide: true,
				searching: true,
				ordering: false,
				dom: '<"tr-head"<"tr-head-title">p><"tr-toolbar"lf>rt<"tr-footer"ip>',
				initComplete: function () {
					$('.tr-head-title').text('Hasil Traceability');
				},
				pageLength: 1,
				lengthMenu: [[1, 5, 10], [1, 5, 10]],
				ajax: {
					url: "<?= site_url($base . '/ajax_list') ?>",
					type: "POST",
					data: function (d) {
						d.nama_produk   = <?= json_encode($nama_produk ?? '') ?>;
						d.kode_produksi = <?= json_encode($kode_produksi ?? '') ?>;
						d.tanggal       = <?= json_encode($tanggal ?? '') ?>;
					},
					dataSrc: function (json) {
						return json.data;
					},
					error: function () {
						$table.css('opacity', 1);
						$loading.data('err', 1).html('<span class="tr-bad">Gagal memuat data. Silakan coba lagi.</span>').show();
					}
				},
				columns: [{ data: 'card', orderable: false, searchable: false }],
				language: {
					processing: "Memuat data...",
					emptyTable: "Tidak ditemukan data Traceability.",
					zeroRecords: "Tidak ditemukan data Traceability.",
					info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
					infoEmpty: "Tidak ada data",
					lengthMenu: "Tampilkan _MENU_ data",
					search: "Cari:",
					paginate: { first: "Awal", last: "Akhir", next: "Berikutnya", previous: "Sebelumnya" }
				}
			});
		});
	</script>
	<?php endif; ?>