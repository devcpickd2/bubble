<?php
/* traceability/card.php
Variabel: $result, $sections, $header_explore */

if (!function_exists('tr_val')) {

	function tr_val($v, $d = '-') { return ($v === null || $v === '') ? $d : html_escape($v); }

	function tr_date($v)
	{
		$t = $v ? strtotime($v) : false;
		return $t ? date('d-m-Y', $t) : '-';
	} 

	// Tombol cetak Excel: memanggil <controller>/print_multiple_excel?uuids=... milik modul masing-masing,
	// berisi HANYA baris yang tampil di hasil trace (tiap modul memakai template Excel-nya sendiri).
	function tr_excel(array $explore, array $rows)
	{
		if (function_exists('can_access') && !can_access('can access export excel')) { return ''; }
		$uuids = [];
		foreach ($rows as $r) { if (!empty($r['uuid'])) { $uuids[] = $r['uuid']; } }
		if (!$uuids) { return ''; }
		$url = base_url($explore['controller'] . '/' . ($explore['excel_method'] ?? 'print_multiple_excel'))
		. '?uuids=' . rawurlencode(implode(',', array_unique($uuids)))
		. (get_instance()->is_audit ? '&mode=audit' : '');
		return '<a href="' . html_escape($url) . '" target="_blank" class="btn btn-excel" title="Cetak Excel"><i class="bx bx-spreadsheet"></i></a>';
	}

	// $head = HTML literal, $rows = array sel yang SUDAH di-escape
	function tr_table(array $head, array $rows)
	{
		if (!$rows) { return '<div class="tr-empty-inline">Tidak ada data.</div>'; }
		$h = '<div class="table-wrapper"><table class="data-table"><thead><tr>';
		foreach ($head as $t) { $h .= '<th>' . $t . '</th>'; }
		$h .= '</tr></thead><tbody>';
		foreach ($rows as $r) {
			$h .= '<tr>';
			foreach ($r as $c) { $h .= '<td>' . $c . '</td>'; }
			$h .= '</tr>';
		}
		return $h . '</tbody></table></div>';
	}

	function tr_section($icon, $title, $body, $pdf = '')
	{
		return '<section class="tr-section"><div class="tr-section-head"><div class="tr-section-title">'
		. '<span class="tr-section-icon"><i class="bx bx-' . $icon . '"></i></span>' . $title . '</div>'
		. ($pdf ? '<div>' . $pdf . '</div>' : '')
		. '</div><div class="tr-section-body">' . $body . '</div></section>';
	}

	// Blok lipat tanpa JavaScript
	function tr_fold($icon, $label, $count, $body)
	{
		return '<details class="tr-fold"><summary><span class="tr-fold-title"><i class="bx bx-' . $icon . '"></i>'
		. '<span>' . $label . ' <small>(' . (int) $count . ' data)</small></span></span>'
		. '<span class="tr-fold-side"><i class="bx bx-chevron-down tr-chevron"></i></span></summary>'
		. '<div class="tr-fold-body">' . $body . '</div></details>';
	}

	function tr_empty($icon, $html)
	{
		return '<div class="tr-empty"><i class="bx bx-' . $icon . '"></i><div>' . $html . '</div></div>';
	}
}

$kode_label = tr_val(implode(', ', $result['kode_list'] ?? []));
?>

<div class="trace-card">

	<!-- ================= HEADER ================= -->
	<div class="trace-header">
		<div>
			<div class="trace-form-title"><?= tr_val($result['no_dokumen'] ?? '', '') ?></div>
			<div class="trace-form-name"><?= tr_val($result['nama_dokumen'] ?? '', '') ?></div>
			<div class="trace-code">Kode Produksi: <strong><?= $kode_label ?></strong></div>
			<div class="trace-meta">
				<span class="badge badge-primary"><i class="bx bx-calendar"></i> <?= tr_date($result['date'] ?? '') ?></span>
				<span class="badge badge-secondary"><i class="bx bx-time-five"></i> Shift <?= tr_val($result['shift'] ?? '') ?></span>
			</div>
		</div>
		<div class="tr-btns"><?= tr_excel($header_explore, [$result]) ?></div>
	</div>

	<!-- ================= BODY ================= -->
	<div class="trace-body">

		<div class="detail-grid">
			<?php
			$details = [
				'Nama Produk'   => $result['nama_produk'] ?? '',
				'Kode Produksi' => implode(', ', $result['kode_list'] ?? []),
				'Best Before'   => $result['best_before'] ?? '',
				'QC'            => $result['nama'] ?? '',
				'Produksi'      => $result['produksi'] ?? '',
				'Catatan'       => $result['catatan'] ?? '',
			];
			foreach ($details as $label => $value): ?>
				<div class="detail-item">
					<div class="detail-label"><?= $label ?></div>
					<div class="detail-value"><?= tr_val($value) ?></div>
				</div>
			<?php endforeach; ?>
		</div>

		<?php
		/* ================= RAW MATERIAL ================= */
		$rows = [];
		foreach (($result['raw_material_rows'] ?? []) as $r) {
			$rows[] = [tr_val($r['bahan']), tr_val($r['batch']), tr_val($r['kode']), tr_val($r['berat']), tr_val($r['status'])];
		}
		?>
		<div class="section-title">Raw Material</div>
		<?= $rows ? tr_table(['Bahan', 'Batch Produksi', 'Kode Bahan', 'Berat', 'Status'], $rows) : tr_empty('info-circle', 'Tidak ada data Raw Material.') ?>

		<?php
		/* ================= FORM TERKAIT (dari $sections) ================= */
		foreach ($sections as $key => $s):
			$data = $result['sections'][$key] ?? [];

			if ($data) {
				$rows = [];
				foreach ($data as $r) {
					$line = [];
					foreach ($s['columns'] as $col) {
						$line[] = in_array($col, ['tanggal', 'date'], true) ? tr_date($r[$col] ?? '') : tr_val($r[$col] ?? '');
					}
					$rows[] = $line;
				}
				$body = tr_fold($s['icon'], 'Data ' . $s['title'], count($rows), tr_table(array_keys($s['columns']), $rows));
				$pdf  = '<div class="tr-btns">' . tr_excel($s['explore'], $data) . '</div>';
			} else {
				$body = tr_empty('info-circle', 'Tidak ada data ' . $s['title'] . '.');
				$pdf  = '';
			}

			echo tr_section($s['icon'], $s['title'], $body, $pdf);
		endforeach;
		?>

	</div><!-- /trace-body -->
</div><!-- /trace-card -->