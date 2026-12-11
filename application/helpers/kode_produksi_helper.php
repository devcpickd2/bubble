<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Pencocokan kode produksi yang berupa rentang.
 *
 * Format yang diasumsikan:  [HURUF][2 digit tahun][3 digit hari][-3 digit akhir][KODE BELAKANG]
 *   PC20101-103AA0  => prefix PC20, hari 101 s/d 103, suffix AA0
 *   PC20102AA0      => prefix PC20, hari 102 (tunggal), suffix AA0
 * Satu kolom bisa berisi beberapa kode dipisah koma: "PC20101-103AA0, PC20104-110AA0"
 */

/** Pecah teks menjadi daftar rentang. Bagian yang tidak cocok format dilewati. */
if (!function_exists('kp_parse')) {
	function kp_parse($raw)
	{
		$out = [];
		foreach (preg_split('/[,;\n]+/', strtoupper((string) $raw)) as $part) {
			$part = preg_replace('/\s+/', '', $part);
			if ($part === '') continue;

			if (preg_match('/^([A-Z]*\d{2})(\d{3})(?:-(\d{1,3}))?([A-Z0-9]*)$/', $part, $m)) {
				$start = $m[2];
				$end   = (isset($m[3]) && $m[3] !== '')
					? substr($start, 0, 3 - strlen($m[3])) . $m[3]   // "101-3" => 103
					: $start;
					$out[] = [
						'prefix' => $m[1],
						'start'  => (int) $start,
						'end'    => (int) $end,
						'suffix' => $m[4],
					];
				}
			}
			return $out;
		}
	}

	/** TRUE jika kode yang dicari (tunggal atau rentang) beririsan dengan salah satu rentang tersimpan. */
	if (!function_exists('kp_match')) {
		function kp_match($stored, $searched)
		{
			$want = kp_parse($searched);

		// Input tidak sesuai format: cocokkan sebagai teks biasa
			if (empty($want)) {
				return stripos((string) $stored, trim((string) $searched)) !== false;
			}

			foreach (kp_parse($stored) as $s) {
				foreach ($want as $w) {
					if ($s['prefix'] === $w['prefix']
						&& $s['suffix'] === $w['suffix']
						&& $w['start'] <= $s['end']
						&& $w['end']   >= $s['start']) {
						return true;
				}
			}
		}
		return false;
	}
}

/**
 * Pola LIKE untuk menyaring di SQL lebih dulu (cepat), lalu rinci dengan kp_match().
 * PC20102AA0 => %PC20%AA0%
 * Hasilnya sudah mencakup semua baris yang mungkin cocok.
 */
if (!function_exists('kp_like_patterns')) {
	function kp_like_patterns($searched)
	{
		$patterns = [];
		foreach (kp_parse($searched) as $w) {
			$patterns[] = '%' . $w['prefix'] . '%' . $w['suffix'] . '%';
		}
		return array_values(array_unique($patterns));
	}
}