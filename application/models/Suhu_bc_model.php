<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Suhu_bc_model extends CI_Model {

	private $db_suhu;

	public function __construct()
	{
		parent::__construct();
		$this->db_suhu = $this->load->database('suhu', TRUE);
	}

	public function get_bubble_slides($start, $end)
	{
		$slides = [];
		for ($d = strtotime($start); $d <= strtotime($end); $d = strtotime('+1 day', $d)) {
			$tgl = date('Y-m-d', $d);
			$slides[$tgl] = [
				'key'    => $tgl,
				'judul'  => date('d-m-Y', $d),
				'labels' => [], 'suhu' => [], 'rh' => []
			];
		}

		$sql = "SELECT s.date, s.pukul, j.suhu, j.rh
		FROM suhu s,
		JSON_TABLE(s.lokasi, '$[*]' COLUMNS (
			nama VARCHAR(100) PATH '$.nama_lokasi',
			suhu VARCHAR(20)  PATH '$.suhu',
			rh   VARCHAR(20)  PATH '$.rh'
			)) j
		WHERE s.date BETWEEN ? AND ? AND j.nama = 'Ruang Produksi (Bubble)'
		ORDER BY s.date, s.pukul, s.id";

		$query = $this->db_suhu->query($sql, [$start, $end]);
		if (!$query) {
			return array_values($slides); // server e-bc tidak bisa dijangkau
		}

		// satu titik per jam; hanya nilai angka (abaikan "Off", "-", kosong)
		$per_jam = [];
		foreach ($query->result() as $r) {
			$suhu = str_replace(',', '.', trim($r->suhu));
			$rh   = str_replace(',', '.', trim($r->rh));
			if (!is_numeric($suhu)) continue;
			$per_jam[$r->date][date('H:i', strtotime($r->pukul))] = [
				'suhu' => (float) $suhu,
				'rh'   => is_numeric($rh) ? (float) $rh : null,
			];
		}

		foreach ($per_jam as $tgl => $jam_list) {
			foreach ($jam_list as $jam => $v) {
				$slides[$tgl]['labels'][] = $jam;
				$slides[$tgl]['suhu'][]   = $v['suhu'];
				$slides[$tgl]['rh'][]     = $v['rh'];
			}
		}
		return array_values($slides);
	}
}