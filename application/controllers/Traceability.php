<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Traceability extends CI_Controller
{
	public $is_audit = 0;
	protected $base = 'traceability';

	// PDF header (Verifikasi Proses Produksi)
	protected $header_explore = [
		'controller' => 'ver_crispy_bubble',
		'params'     => ['tanggal' => 'date', 'id' => 'id']
	]; 

	// match 'kode'    -> cocok dengan salah satu kode produksi header
	// match 'tanggal' -> cocok dengan tanggal header
	// columns: 'Label' => nama_kolom
	protected $sections = [
		'pengayakan' => [
			'title' => 'Pengayakan', 'icon' => 'filter-alt', 'table' => 'pem_pengayakan_active',
			'match' => 'kode', 'kode_col' => 'kode_produksi', 'date_col' => 'tanggal',
			'columns' => ['Tanggal' => 'tanggal', 'Shift' => 'shift', 'Nama Barang' => 'nama_barang', 'Kode Produksi' => 'kode_produksi',
			'Exp' => 'exp_date', 'Jumlah' => 'jumlah_barang', 'Screen Mess' => 'screen_mess', 'Kerikil' => 'kerikil', 'Benang' => 'benang'],
			'explore' => ['controller' => 'pem_pengayakan', 'params' => ['tanggal' => 'tanggal', 'id' => 'id']]
		],
		'metal' => [
			'title' => 'Metal Detector', 'icon' => 'magnet', 'table' => 'metal_active',
			'match' => 'kode', 'kode_col' => 'kode_produksi', 'date_col' => 'date',
			'columns' => ['Tanggal' => 'date', 'Shift' => 'shift', 'Pukul' => 'pukul', 'Kode Produksi' => 'kode_produksi', 'No Program' => 'no_program', 'Keterangan' => 'keterangan'],
			'explore' => ['controller' => 'metal', 'params' => ['tanggal' => 'date', 'id' => 'id']]
		],
		'false_rejection' => [
			'title' => 'Monitoring False Rejection', 'icon' => 'block', 'table' => 'mon_false_rejection_active',
			'match' => 'kode', 'kode_col' => 'kode_produksi', 'date_col' => 'tanggal',
			'columns' => ['Tanggal' => 'tanggal', 'Shift' => 'shift', 'Mesin' => 'mesin', 'Kode Produksi' => 'kode_produksi',
			'Tidak Lolos' => 'jumlah_pack_bag_tidak_lolos', 'Kontaminan' => 'jenis_kontaminan', 'Posisi' => 'posisi_kontaminan', 'Catatan' => 'catatan'],
			'explore' => ['controller' => 'mon_false_rejection', 'params' => ['tanggal' => 'tanggal', 'id' => 'id']]
		],
		'ver_magnet' => [
			'title' => 'Verifikasi Magnet Trap', 'icon' => 'magnet', 'table' => 'ver_magnet_active',
			'match' => 'kode', 'kode_col' => 'kode_produksi', 'date_col' => 'tanggal',
			'columns' => ['Tanggal' => 'tanggal', 'Shift' => 'shift', 'Nama Produk' => 'nama_produk', 'Kode Produksi' => 'kode_produksi', 'Jumlah Temuan' => 'jumlah_temuan', 'Keterangan' => 'keterangan'],
			'explore' => ['controller' => 'ver_magnet', 'params' => ['tanggal' => 'tanggal', 'id' => 'id']]
		],
		'kon_asing' => [
			'title' => 'Kontaminasi Asing', 'icon' => 'error', 'table' => 'kon_asing_active',
			'match' => 'kode', 'kode_col' => 'kode_produksi', 'date_col' => 'tanggal',
			'columns' => ['Tanggal' => 'tanggal', 'Shift' => 'shift', 'Pukul' => 'pukul', 'Jenis Kontaminan' => 'jenis_kontaminan', 'Produk' => 'produk',
			'Kode Produksi' => 'kode_produksi', 'Tahapan' => 'tahapan', 'Keterangan' => 'keterangan'],
			// kolom id di tabel kon_asing bernilai 0 semua, jadi PDF hanya kirim tanggal
			'explore' => ['controller' => 'kon_asing', 'params' => ['tanggal' => 'tanggal']]
		],
		'release' => [
			'title' => 'Data Release', 'icon' => 'package', 'table' => 'data_release_active',
			'match' => 'kode', 'kode_col' => 'kode_produksi', 'date_col' => 'tanggal',
			'columns' => ['Tanggal' => 'tanggal', 'Nama Produk' => 'nama_produk', 'Kode Produksi' => 'kode_produksi', 'Best Before' => 'best_before', 'Jumlah' => 'jumlah', 'Keterangan' => 'keterangan'],
			'explore' => ['controller' => 'data_release', 'params' => ['tanggal' => 'tanggal', 'id' => 'id']]
		],
		'sanitasi' => [
			'title' => 'Pemeriksaan Sanitasi', 'icon' => 'droplet', 'table' => 'pem_sanitasi_active',
			'match' => 'tanggal', 'date_col' => 'tanggal',
			'columns' => ['Tanggal' => 'tanggal', 'Shift' => 'shift', 'Pukul' => 'pukul', 'Standar' => 'std_handbasin', 'Keterangan' => 'keterangan', 'QC' => 'nama'],
			'explore' => ['controller' => 'pem_sanitasi', 'params' => ['tanggal' => 'tanggal', 'id' => 'id']]
		],
		'keb_produksi' => [
			'title' => 'Kebersihan Ruang Produksi', 'icon' => 'brush', 'table' => 'keb_produksi_active',
			'match' => 'tanggal', 'date_col' => 'tanggal',
			'columns' => ['Tanggal' => 'tanggal', 'Shift' => 'shift', 'QC' => 'nama'],
			'explore' => ['controller' => 'keb_produksi', 'params' => ['tanggal' => 'tanggal', 'id' => 'id']]
		],
		'kondisi_kerja' => [
			'title' => 'Kondisi Kerja', 'icon' => 'user-check', 'table' => 'kondisi_kerja_active',
			'match' => 'tanggal', 'date_col' => 'date',
			'columns' => ['Tanggal' => 'date', 'Shift' => 'shift', 'Area' => 'area', 'Pukul' => 'pukul', 'QC' => 'nama'],
			'explore' => ['controller' => 'kondisi_kerja', 'params' => ['tanggal' => 'date', 'id' => 'id']]
		],
	];

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Traceability_model');
		$this->Traceability_model->is_audit = $this->is_audit;
	}

	public function index()
	{
		$this->render_index([]);
	}

	public function search()
	{
		$nama_produk   = trim((string) $this->input->get('nama_produk', TRUE));
		$kode_produksi = trim((string) $this->input->get('kode_produksi', TRUE));
		$tanggal       = $this->clean_tanggal($this->input->get('tanggal', TRUE));

		if ($nama_produk === '' && $kode_produksi === '' && $tanggal === '') {
			redirect($this->base);
			return;
		}

		if ($nama_produk !== '' && $kode_produksi === '') {
			$this->render_index([
				'nama_produk'   => $nama_produk,
				'tanggal'       => $tanggal,
				'error_message' => 'Kode Produksi wajib diisi apabila pencarian menggunakan Nama Produk.'
			]);
			return;
		}

		$this->render_index([
			'nama_produk'   => $nama_produk,
			'kode_produksi' => $kode_produksi,
			'tanggal'       => $tanggal,
			'search_mode'   => TRUE
		]);
	}

	// Terima hanya format Y-m-d yang valid; selain itu dianggap kosong
	private function clean_tanggal($value)
	{
		$value = trim((string) $value);
		$d = DateTime::createFromFormat('Y-m-d', $value);
		return ($d && $d->format('Y-m-d') === $value) ? $value : '';
	}

	private function render_index(array $overrides)
	{
		$data = array_merge([
			'nama_produk'   => '',
			'kode_produksi' => '',
			'tanggal'       => '',
			'error_message' => '',
			'search_mode'   => FALSE,
			'active_nav'    => 'traceability',
			'base'       => $this->base,
			'is_audit'   => $this->is_audit
		], $overrides);

		$this->load->view('partials/head', $data);
		$this->load->view('traceability/index', $data);
		$this->load->view('partials/footer');
	}

	public function ajax_list()
	{
		$draw   = (int) $this->input->post('draw');
		$start  = (int) $this->input->post('start');
		$length = (int) $this->input->post('length');

		$nama_produk   = trim((string) $this->input->post('nama_produk', TRUE));
		$kode_produksi = trim((string) $this->input->post('kode_produksi', TRUE));
		$tanggal       = $this->clean_tanggal($this->input->post('tanggal', TRUE));

		$search_data = $this->input->post('search');
		$search = is_array($search_data) ? trim((string) ($search_data['value'] ?? '')) : '';

		$total    = $this->Traceability_model->count_header($nama_produk, $kode_produksi, '', $tanggal);
		$filtered = $this->Traceability_model->count_header($nama_produk, $kode_produksi, $search, $tanggal);
		$rows     = $this->Traceability_model->get_header_page($nama_produk, $kode_produksi, $search, $start, $length, $tanggal);
		$form     = $this->Traceability_model->get_form(7);

		$data = [];
		foreach ($rows as $row) {
			$data[] = ['card' => $this->load->view('traceability/card', [
				'result'         => $this->build_result($row, $form),
				'sections'       => $this->sections,
				'header_explore' => $this->header_explore
			], TRUE)];
		}

		echo json_encode([
			'draw'            => $draw,
			'recordsTotal'    => $total,
			'recordsFiltered' => $filtered,
			'data'            => $data
		]);
	}

	private function build_result(array $row, $form)
	{
		$no_dokumen = $form ? $form->nomor_dokumen : '';
		if ($form && !empty($form->nomor_revisi)) {
			$no_dokumen .= '/' . $form->nomor_revisi;
		}

		$kode_list = array_values(array_filter(array_map('trim', explode(',', (string) $row['kode_produksi']))));

		$row['no_dokumen']   = $no_dokumen;
		$row['nama_dokumen'] = $form ? $form->nama_form : '';
		$row['kode_list']    = $kode_list;
		$row['raw_material_rows'] = $this->parse_raw_material($row['raw_material'] ?? '', $kode_list);

		// kode dinormalisasi (huruf kecil, tanpa spasi) untuk pencocokan
		$codes = [];
		foreach ($kode_list as $k) {
			$codes[] = strtolower(preg_replace('/\s+/', '', $k));
		}
		$codes = array_values(array_unique($codes));

		$row['sections'] = [];
		foreach ($this->sections as $key => $s) {
			$row['sections'][$key] = $s['match'] === 'kode'
			? $this->Traceability_model->get_by_kode($s['table'], $s['kode_col'], $codes, $s['date_col'])
			: $this->Traceability_model->get_by_date($s['table'], $s['date_col'], $row['date']);
		}

		return $row;
	}

	// raw_material: 1 baris per bahan -> "Nama,kode,berat,status,kode,berat,status,..." (1 grup = 1 batch)
	private function parse_raw_material($text, array $kode_list)
	{
		$out = [];
		foreach (preg_split('/\r?\n/', (string) $text) as $line) {
			$cols = array_map('trim', explode(',', $line));
			$bahan = array_shift($cols);
			if ($bahan === '' || $bahan === null) {
				continue;
			}
			foreach (array_chunk($cols, 3) as $i => $c) {
				if (count($c) < 3 || implode('', $c) === '') {
					continue;
				}
				$out[] = ['bahan' => $bahan, 'batch' => $kode_list[$i] ?? '-', 'kode' => $c[0], 'berat' => $c[1], 'status' => $c[2]];
			}
		}
		return $out;
	}
}