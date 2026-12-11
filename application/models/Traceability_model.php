<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Traceability_model extends CI_Model
{
	public $is_audit = 0;

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
		$this->load->helper('kode_produksi'); 
	}

	public function get_form($id)
	{
		return $this->db->where('id', $id)->get('form')->row();
	}

	protected function filter_audit($table, $alias)
	{
		if (!$this->is_audit) {
			$this->db->where("{$alias}.is_audit", 0);
			return;
		}
		$this->db->where(
			"({$alias}.is_audit = 1 OR NOT EXISTS (SELECT 1 FROM {$table} a2 WHERE a2.uuid = {$alias}.uuid AND a2.is_audit = 1))",
			NULL,
			FALSE
		);
	}

	// =====================================================================
	// HEADER: ver_crispy_bubble (1 baris = 1 halaman)
	// =====================================================================

	public function count_header($nama_produk = '', $kode_produksi = '', $search = '', $tanggal = '')
	{
		$this->header_filters($nama_produk, $kode_produksi, $search, $tanggal);
		return (int) $this->db->count_all_results();
	}

	public function get_header_page($nama_produk = '', $kode_produksi = '', $search = '', $start = 0, $length = 10, $tanggal = '')
	{
		$length = (int) $length > 0 ? (int) $length : 10;

		$this->header_filters($nama_produk, $kode_produksi, $search, $tanggal);
		$this->db->select('v.*');
		$this->db->order_by('v.date', 'DESC');
		$this->db->order_by('v.id', 'DESC');
		$this->db->limit($length, max(0, (int) $start));

		$query = $this->db->get();
		return $query ? $query->result_array() : [];
	}

	protected function header_filters($nama_produk, $kode_produksi, $search, $tanggal = '')
	{
		// Kode produksi berformat rentang (mis. PC20102AA0): cari id-nya DULU,
		// sebelum query utama disusun, supaya query builder tidak tercampur.
		$ids = null;
		if ($kode_produksi !== '' && !empty(kp_parse($kode_produksi))) {
			$ids = $this->get_ids_by_kode_produksi($kode_produksi);
		}

		$this->db->from('ver_crispy_bubble_active v');
		$this->filter_audit('ver_crispy_bubble_active', 'v');

		if ($kode_produksi !== '') {
			if ($ids === null) {
				// format tidak dikenali (mis. hanya "PF23"): pencarian lama
				$this->add_loose_like('v.kode_produksi', $kode_produksi);
			} else {
				$this->db->where_in('v.id', empty($ids) ? [0] : $ids);
			}
		}
		if ($tanggal !== '') {
			// kolom date bisa bertipe date/datetime, jadi dibandingkan per tanggal
			$this->db->where('DATE(v.date) = ' . $this->db->escape($tanggal), NULL, FALSE);
		}
		if ($nama_produk !== '') {
			$this->add_loose_like('v.nama_produk', $nama_produk);
		}
		if ($search !== '') {
			$like = $this->db->escape('%' . $this->normalize($search) . '%');
			$this->db->where('(' . $this->norm_sql('v.nama_produk') . ' LIKE ' . $like . ' OR ' . $this->norm_sql('v.kode_produksi') . ' LIKE ' . $like . ')', NULL, FALSE);
		}
	}

	// =====================================================================
	// FORM TERKAIT
	// =====================================================================

	// $codes sudah dinormalisasi (huruf kecil, tanpa spasi). Cocok untuk kode tunggal, beberapa kode
	// dipisah koma, maupun RENTANG (PH11101-08BA0 cocok dengan PH11101BA0, dan sebaliknya).
	public function get_by_kode($table, $kode_col, array $codes, $order_col)
	{
		if (empty($codes)) {
			return [];
		}

		$searched = implode(',', $codes);
		$col_sql  = $this->norm_sql($kode_col);

		// 1. saring kasar di SQL: cocok persis (FIND_IN_SET) ATAU pola rentang (prefix%suffix)
		$or = [];
		foreach ($codes as $code) {
			$or[] = 'FIND_IN_SET(' . $this->db->escape($code) . ', ' . $col_sql . ') > 0';
		}
		foreach (kp_like_patterns($searched) as $p) {
			$or[] = $col_sql . ' LIKE ' . $this->db->escape(strtolower($p));
		}

		$this->filter_audit($table, $table); 
		$this->db->where('(' . implode(' OR ', $or) . ')', NULL, FALSE);
		$this->db->order_by($order_col, 'ASC');
		$this->db->order_by('id', 'ASC');

		$query = $this->db->get($table);
		$rows  = $query ? $query->result_array() : [];

		// 2. saring tepat di PHP: rentang beririsan, atau kode cocok persis
		$key = (strpos($kode_col, '.') !== false) ? substr(strrchr($kode_col, '.'), 1) : $kode_col;
		$out = [];
		foreach ($rows as $r) {
			$val = isset($r[$key]) ? $r[$key] : '';
			$exact = array_intersect($codes, explode(',', $this->normalize($val)));
			if (!empty($exact) || kp_match($val, $searched)) {
				$out[] = $r;
			}
		}
		return $out;
	}

	public function get_by_date($table, $date_col, $date)
	{
		if (empty($date)) {
			return [];
		}

		$this->filter_audit($table, $table);
		$this->db->where($date_col, date('Y-m-d', strtotime($date)));
		$this->db->order_by('id', 'ASC');

		$query = $this->db->get($table);
		return $query ? $query->result_array() : [];
	}

	// =====================================================================
	// HELPER
	// =====================================================================

	protected function normalize($value)
	{
		return strtolower(preg_replace('/\s+/', '', (string) $value));
	}

	protected function norm_sql($column)
	{
		return "REPLACE(LOWER({$column}), ' ', '')";
	}

	protected function add_loose_like($column, $value)
	{
		$this->db->where($this->norm_sql($column) . ' LIKE ' . $this->db->escape('%' . $this->normalize($value) . '%'), NULL, FALSE);
	}

	// Id header yang kode_produksi-nya (tunggal / rentang / beberapa kode) cocok dengan yang dicari.
	protected $kp_cache = [];

	public function get_ids_by_kode_produksi($kode_produksi)
	{
		$key = $this->normalize($kode_produksi);
		if (isset($this->kp_cache[$key])) {
			return $this->kp_cache[$key];
		}

		$patterns = kp_like_patterns($kode_produksi);
		if (empty($patterns)) {
			return $this->kp_cache[$key] = [];
		}

		// 1. saring kasar di SQL (spasi & huruf besar/kecil diabaikan, sama seperti add_loose_like)
		$col = $this->norm_sql('v.kode_produksi');
		$this->db->select('v.id, v.kode_produksi');
		$this->db->from('ver_crispy_bubble_active v');
		$this->filter_audit('ver_crispy_bubble_active', 'v');
		$this->db->group_start();
		foreach (array_values($patterns) as $i => $p) {
			$cond = $col . ' LIKE ' . $this->db->escape(strtolower($p));
			if ($i) {
				$this->db->or_where($cond, NULL, FALSE);
			} else {
				$this->db->where($cond, NULL, FALSE);
			}
		}
		$this->db->group_end();
		$query = $this->db->get();
		$rows  = $query ? $query->result() : [];

		// 2. saring tepat di PHP: rentang hari harus beririsan
		$ids = [];
		foreach ($rows as $r) {
			if (kp_match($r->kode_produksi, $kode_produksi)) {
				$ids[] = (int) $r->id;
			}
		}
		return $this->kp_cache[$key] = $ids;
	}
}