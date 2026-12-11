<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard_model extends CI_Model
{
	private $stat_tabel = 'ver_crispy_bubble';

	// kunci => kolom di DB + rentang nilai wajar (di luar rentang dianggap salah input)
	private $stat_kolom = [
		'diameter'     => ['kolom' => 'diameter_crispy_bubble'],
		'bulk_density' => ['kolom' => 'bulk_density'],
		'kadar_air'    => ['kolom' => 'kadar_air_produk_2'],
	];

	// Tonase per bulan dalam satu tahun: bulan (1-12), hk, total
	public function tonase($start, $end)
	{
		return $this->db->select('bulan, hk, jumlah_tonase')
		->where('bulan >=', $start)
		->where('bulan <=', $end)
		->order_by('bulan', 'ASC')
		->get('tonase')->result_array();
	}
	
	// Ketidaksesuaian per hari: ['2026-11-19' => [['nama'=>..,'jumlah'=>..], ...]]
	public function ketidaksesuaian_harian($start, $end)
	{
		$rows = $this->db->select('tanggal, UPPER(TRIM(uraian_ketidaksesuaian)) AS nama, COUNT(*) AS jumlah', false)
		->where('tanggal >=', $start)
		->where('tanggal <=', $end)
		->where('is_audit', 0)
		->where('deleted_at IS NULL', null, false)
		->group_by('tanggal, nama', false)
		->order_by('tanggal', 'ASC')
		->order_by('jumlah', 'DESC')
		->get('tidak_produk')->result_array();

		return $this->per_tanggal($rows);
	}

	// Kontaminasi per hari: format sama seperti di atas
	public function kontaminasi_harian($start, $end)
	{
		$rows = $this->db->select('tanggal, UPPER(TRIM(jenis_kontaminan)) AS nama, COUNT(*) AS jumlah', false)
		->where('tanggal >=', $start)
		->where('tanggal <=', $end)
		->where('is_audit', 0)
		->where('deleted_at IS NULL', null, false)
		->group_by('tanggal, nama', false)
		->order_by('tanggal', 'ASC')
		->order_by('jumlah', 'DESC')
		->get('kon_asing')->result_array();

		return $this->per_tanggal($rows);
	}

	// Rincian ketidaksesuaian per kejadian
	public function ketidaksesuaian_detail($start, $end)
	{
		return $this->db->select('tanggal, produk, UPPER(TRIM(uraian_ketidaksesuaian)) AS nama', false)
		->where('tanggal >=', $start)
		->where('tanggal <=', $end)
		->where('is_audit', 0)
		->where('deleted_at IS NULL', null, false)
		->order_by('tanggal', 'ASC')
		->get('tidak_produk')->result_array();
	}

// Rincian kontaminasi per kejadian
	public function kontaminasi_detail($start, $end)
	{
		return $this->db->select('tanggal, produk, kode_produksi, UPPER(TRIM(jenis_kontaminan)) AS nama', false)
		->where('tanggal >=', $start)
		->where('tanggal <=', $end)
		->where('is_audit', 0)
		->where('deleted_at IS NULL', null, false)
		->order_by('tanggal', 'ASC')
		->get('kon_asing')->result_array();
	}

	// Parameter Finish Good per hari:
	// ['2026-11-19' => ['diameter' => ['min'=>..,'max'=>..,'sum'=>..,'n'=>..], ...]]
	// sum + n disimpan supaya JS bisa menggabungkan hari menjadi bulan dengan rata-rata yang benar.
	public function stat_harian($start, $end)
	{
		$kolom = [];
		foreach ($this->stat_kolom as $cfg) {
			$kolom[] = $cfg['kolom'];
		}

		$rows = $this->db->select('date, ' . implode(', ', $kolom))
		->where('date >=', $start)
		->where('date <=', $end)
		->where('is_audit', 0)
		->where('deleted_at IS NULL', null, false)
		->order_by('date', 'ASC')
		->get($this->stat_tabel)->result_array();

		$out = [];
		foreach ($rows as $r) {
			foreach ($this->stat_kolom as $kunci => $cfg) {
				$nilai = $this->parse_nilai($r[$cfg['kolom']]);
				if (!$nilai) {
					continue;
				}
				$tgl = $r['date'];
				if (!isset($out[$tgl][$kunci])) {
					$out[$tgl][$kunci] = ['min' => min($nilai), 'max' => max($nilai), 'sum' => 0, 'n' => 0];
				}
				$a = &$out[$tgl][$kunci];
				$a['min'] = min($a['min'], min($nilai));
				$a['max'] = max($a['max'], max($nilai));
				$a['sum'] += array_sum($nilai);
				$a['n']   += count($nilai);
				unset($a);
			}
		}
		return $out;
	}

// Suhu pusat produk (standar 50-60) per hari: ['2026-11-30' => ['min','max','sum','n','out']]
	public function suhu_pusat_harian($start, $end)
	{
		$rows = $this->db->select('date, suhu_produk_50_60')
		->where('date >=', $start)
		->where('date <=', $end)
		->where('is_audit', 0)
		->where('deleted_at IS NULL', null, false)
		->get($this->stat_tabel)->result_array();

		$out = [];
		foreach ($rows as $r) {
			foreach ($this->parse_nilai($r['suhu_produk_50_60'], 0, 200) as $v) {
				$t = $r['date'];
				if (!isset($out[$t])) {
					$out[$t] = ['min' => $v, 'max' => $v, 'sum' => 0, 'n' => 0, 'out' => 0];
				}
				$out[$t]['min']  = min($out[$t]['min'], $v);
				$out[$t]['max']  = max($out[$t]['max'], $v);
				$out[$t]['sum'] += $v;
				$out[$t]['n']++;
				if ($v < 50 || $v > 60) {
					$out[$t]['out']++;
				}
			}
		}
		return $out;
	}

	// ---------- helper ----------

	private function per_tanggal($rows)
	{
		$out = [];
		foreach ($rows as $r) {
			$out[$r['tanggal']][] = ['nama' => $r['nama'], 'jumlah' => (int) $r['jumlah']];
		}
		return $out;
	}

// "3.78, 4.12, 7.88%, -, P.129" => [3.78, 4.12, 7.88]
	private function parse_nilai($teks, $min = null, $max = null)
	{
		$nilai = [];
		foreach (preg_split('/\s*[;\/]\s*|,\s+/', (string) $teks) as $p) {
			$v = str_replace(',', '.', trim(str_replace('%', '', $p)));
			if (!preg_match('/^\d+(\.\d+)?$/', $v)) {
				continue;
			}
			$n = (float) $v;
			if (($min !== null && $n < $min) || ($max !== null && $n > $max)) {
				continue;
			}
			$nilai[] = $n;
		}
		return $nilai;
	}
}