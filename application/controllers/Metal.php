<?php
defined('BASEPATH') or exit('No direct script access allowed');
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\MemoryDrawing;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelHigh;

class Metal extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('metal_model');
		$this->load->model('login_model');
		$this->load->library('form_validation');
		$this->load->library('datatable_ssr');

		if (!$this->login_model->current_user()) {
			redirect('login');
		}
		// Cek akses per method (key permission sama dengan yang dipakai di button)
		$akses = [
			'tambah'                    => 'can access add button',
			'hapus'                     => 'can access delete button', 
			'trash'                     => 'can access recycle',
			'restore'                   => 'can access recycle',
			'print_multiple_excel'      => 'can access export excel',
			'verifikasi_produksi'       => 'can access approve button',
			'verifikasi_multi_produksi' => 'can access approve button',
			'verifikasi_spv'            => 'can access verify button',
			'verifikasi_multi_spv'      => 'can access verify button',
		];

		$method = $this->router->fetch_method();
		if (isset($akses[$method]) && !can_access($akses[$method])) {
			if (strpos($method, 'verifikasi') === 0) {
                // request AJAX -> balas JSON supaya popup menampilkan pesannya
				echo json_encode(['status' => false, 'message' => 'Akses ditolak']);
				exit;
			}
			show_error('Akses ditolak!!!', 403);
		}
	}

	/* ===== BAGIAN 1 : INDEX ===== */

	public function index()
	{
		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->metal_model, 'format_datatable_row');
		}

		$data = array('active_nav' => 'metal');
		$this->load->view('partials/head', $data);
		$this->load->view('metal/metal', $data);
		$this->load->view('partials/footer');
	}

	/* ===== BAGIAN 2 : TAMBAH ===== */

	public function tambah()
	{
		if ($this->input->server('REQUEST_METHOD') === 'POST') {
			$username = $this->session->userdata('nama');
			$insert   = $this->metal_model->insert($username);

			if ($insert) {
				$this->session->set_flashdata('success_msg', 'Data Pemeriksaan Metal Detector berhasil disimpan');
			} else {
				$this->session->set_flashdata('error_msg', 'Gagal menyimpan data Pemeriksaan Metal Detector');
			}
			redirect('metal');
		}

		$data = array('active_nav' => 'metal');
		$this->load->view('partials/head', $data);
		$this->load->view('metal/create', $data);
		$this->load->view('partials/footer');
	}

    /* =====================================================
     * BAGIAN 3 : EDIT & UPDATE DATA
     * ===================================================== */
    // Tampilkan form edit
    public function edit($uuid)
    {
    	$row = $this->metal_model->get_by_uuid($uuid);
    	if (!$row) {
    		show_404();
    	}
    	$izin = ((int) $row->is_audit === 1) ? 'can access audit page' : 'can access edit button';
    	if (!can_access($izin)) {
    		show_error('Akses ditolak!!!', 403);
    	}
    	
    	$audit_diubah = [];

    	if ((int) $row->is_audit === 1) {
    		$this->load->model('Master_audit_model');

    		foreach ($this->Master_audit_model->get_active_by_form('metal') as $rule) {
    			$f = $rule->field_name;
    			if (!property_exists($row, $f)) {
    				continue;
    			}

    			$now = ($row->$f === 'terdeteksi') ? 'terdeteksi' : 'tidak terdeteksi';
    			$std = (string) $rule->standard_value;

    			if ($now !== $std) {
    				$audit_diubah[$f] = ['dari' => $now, 'ke' => $std];
    				$row->$f = ($std === 'terdeteksi') ? 'terdeteksi' : '';
    			}
    		}
    	}

    	$data['data']         = $row;
    	$data['audit_diubah'] = $audit_diubah;
    	$this->load->view('partials/head', $data);
    	$this->load->view('metal/edit', $data);
    	$this->load->view('partials/footer');
    }

    public function update()
    {
    	if ($this->input->server('REQUEST_METHOD') !== 'POST') {
    		redirect('metal');
    	}

    	$uuid = $this->input->post('uuid');
    	$row  = $this->metal_model->get_by_uuid($uuid);
    	if (!$row) {
    		show_404();
    	}
    	$is_audit = ((int) $row->is_audit === 1);
    	$izin = $is_audit ? 'can access audit page' : 'can access edit button';
    	if (!can_access($izin)) {
    		show_error('Akses ditolak!!!', 403);
    	}

    	$username = $this->session->userdata('nama');
    	$ok = $is_audit
    	? $this->metal_model->update_audit($uuid)
    	: $this->metal_model->update($uuid, $username);

    	if ($ok) {
    		$this->session->set_flashdata('success_msg', $is_audit
    			? 'Data Audit Pemeriksaan Metal Detector berhasil di Update'
    			: 'Data Pemeriksaan Metal Detector berhasil diupdate');
    		redirect($is_audit ? 'metal/audit' : 'metal');
    	}

    	$this->session->set_flashdata('error_msg', $is_audit
    		? 'Data Audit Pemeriksaan Metal Detector gagal di Update'
    		: 'Gagal update data Pemeriksaan Metal Detector');
    	redirect('metal/edit/' . $uuid);
    }

        // Halaman audit
    public function audit()
    {
    	$this->metal_model->set_audit_mode(true);  

    	if ($this->input->method() === 'post') {
    		return $this->datatable_ssr->run($this->metal_model, 'format_audit_datatable_row');
    	}

    	$data = array('active_nav' => 'metal');
    	$this->load->view('partials/head', $data);
    	$this->load->view('metal/audit', $data);
    	$this->load->view('partials/footer');
    }

// Dipanggil saat tombol edit di halaman audit diklik pada data yang belum punya salinan
    public function copy_to_audit($uuid)
    {
    	$clone = $this->metal_model->copy_to_audit($uuid);
    	if (!$clone) {
    		$this->session->set_flashdata('error_msg', 'Gagal membuat salinan data audit.');
    		redirect('metal/audit');
    	}
    	redirect('metal/edit/' . $clone->uuid);
    }
    /* ===== BAGIAN 4 : HAPUS (SAMPAH) & PULIHKAN ===== */

    public function hapus($uuid)
    {
    	if ($this->metal_model->delete($uuid)) {
    		$this->session->set_flashdata('success_msg', 'Data berhasil dipindah ke sampah');
    	} else {
    		$this->session->set_flashdata('error_msg', 'Gagal menghapus data');
    	}
    	redirect('metal');
    }

    public function trash()
    {
        // harus dipanggil SEBELUM datatable_ssr->run()
    	$this->metal_model->set_trash_mode(true);

    	if ($this->input->method() === 'post') {
    		return $this->datatable_ssr->run($this->metal_model, 'format_trash_row');
    	}

    	$data = array('active_nav' => 'metal');
    	$this->load->view('partials/head', $data);
    	$this->load->view('metal/trash', $data);
    	$this->load->view('partials/footer');
    }

    public function restore($uuid)
    {
    	if ($this->metal_model->restore($uuid)) {
    		$this->session->set_flashdata('success_msg', 'Data berhasil dipulihkan');
    	} else {
    		$this->session->set_flashdata('error_msg', 'Gagal memulihkan data');
    	}
    	redirect('metal/trash');
    }

    /* ===== BAGIAN 5 : RINGKASAN & HITUNG DATA BELUM ===== */

    public function summary()
    {
    	$s = $this->metal_model->get_summary($this->input->get('tanggal'));
    	$this->output->set_content_type('application/json')->set_output(json_encode($s));
    }

    // Dipakai pop up "Setujui Semua" / "Diketahui Semua"
    public function count_belum()
    {
    	$jenis   = $this->input->get('jenis') === 'SPV' ? 'SPV' : 'Produksi';
    	$tanggal = (string) $this->input->get('tanggal');

    	$this->output->set_content_type('application/json')->set_output(json_encode(array(
    		'jumlah' => (int) $this->metal_model->count_belum($jenis, $tanggal),
    	)));
    }

    /* ===== BAGIAN 6 : VERIFIKASI (0 = Created, 1 = Verified, 2 = Not Verified) ===== */

    private function _json($ok, $message)
    {
    	$this->output
    	->set_content_type('application/json')
    	->set_output(json_encode(array(
    		'status'  => (bool) $ok,
    		'message' => $message,
    	)));
    }

    public function verifikasi_spv()
    {
    	$uuid   = $this->input->post('uuid');
    	$status = (int) $this->input->post('status');
    	$nama   = $this->session->userdata('nama');

    	if ($status !== 1 && $status !== 2) {
    		return $this->_json(false, 'Status tidak valid');
    	}

    	$ok = $this->metal_model->update_spv($uuid, $status, $nama);

    	return $ok
    	? $this->_json(true, 'Status Supervisor berhasil disimpan')
    	: $this->_json(false, 'Gagal menyimpan verifikasi SPV');
    }

    public function verifikasi_produksi()
    {
    	$uuid   = $this->input->post('uuid');
    	$status = (int) $this->input->post('status');
    	$nama   = $this->session->userdata('nama');

    	if ($status !== 1 && $status !== 2) {
    		return $this->_json(false, 'Status tidak valid');
    	}

    	$ok = $this->metal_model->update_produksi($uuid, $status, $nama);

    	return $ok
    	? $this->_json(true, 'Status Produksi berhasil disimpan')
    	: $this->_json(false, 'Gagal menyimpan verifikasi Produksi');
    }

    public function verifikasi_multi_spv()
    {
    	$tanggal = (string) $this->input->post('tanggal');
    	$status  = (int) $this->input->post('status');
    	$nama    = $this->session->userdata('nama');

    	if (empty($tanggal) || ($status !== 1 && $status !== 2)) {
    		return $this->_json(false, 'Tanggal atau status tidak valid');
    	}

    	$jumlah = $this->metal_model->update_spv_by_tanggal($tanggal, $status, $nama);

    	return $jumlah > 0
    	? $this->_json(true, $jumlah . ' Data berhasil disetujui Supervisor pada tanggal ' . $tanggal)
    	: $this->_json(false, 'Semua data sudah disetujui Supervisor untuk tanggal ' . $tanggal);
    }

    public function verifikasi_multi_produksi()
    {
    	$tanggal = (string) $this->input->post('tanggal');
    	$status  = (int) $this->input->post('status');
    	$nama    = $this->session->userdata('nama');

    	if (empty($tanggal) || ($status !== 1 && $status !== 2)) {
    		return $this->_json(false, 'Tanggal atau status tidak valid');
    	}

    	$jumlah = $this->metal_model->update_produksi_by_tanggal($tanggal, $status, $nama);

    	return $jumlah > 0
    	? $this->_json(true, $jumlah . ' Data berhasil diketahui pada tanggal ' . $tanggal)
    	: $this->_json(false, 'Semua data sudah diketahui Produksi untuk tanggal ' . $tanggal);
    }

    /* ===== BAGIAN 7 : CETAK EXCEL ===== */

    public function print_multiple_excel()
    {
		// Langkah 1: ambil data sesuai uuid yang dicentang
    	$allData = array();
    	foreach (explode(',', (string) $this->input->get('uuids')) as $uuid) {
    		$row = $this->metal_model->get_by_uuid($uuid);
    		if (!empty($row)) {
    			$allData[] = $row;
    		}
    	}

    	if (empty($allData)) {
    		$this->session->set_flashdata('error_msg', 'Data yang dipilih tidak ditemukan');
    		redirect('metal');
    	}

		// Langkah 2: urutkan dari yang paling lama
    	usort($allData, function ($a, $b) {
    		return strtotime($a->created_at) - strtotime($b->created_at);
    	});

		// Langkah 3: buka template Excel
    	$spreadsheet = IOFactory::load(FCPATH . 'assets/excel/Pemeriksaan Metal Detector.xlsx');
    	$sheet = $spreadsheet->getActiveSheet();
    	$sheet->setCellValue('A1', 'PT Charoen Pokphand Indonesia');

    	$hari = array(
    		'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu',
    		'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu',
    	);
    	$first = $allData[0];
    	$sheet->setCellValue('A6', 'Hari / Tanggal : ' . $hari[date('l', strtotime($first->date))] . ', ' . date('d-m-Y', strtotime($first->date)));

		// Langkah 4: isi baris data (mulai baris 11)
    	$shiftArray   = array();
    	$catatanArray = array();
    	$row = 11;

    	foreach ($allData as $data) {
    		if (!empty($data->shift) && !in_array($data->shift, $shiftArray)) {
    			$shiftArray[] = $data->shift;
    		}

    		$sheet->setCellValue('A' . $row, !empty($data->pukul) ? substr($data->pukul, 0, 5) : '');
    		$sheet->setCellValue('B' . $row, $data->nama_produk . ' / ' . $data->kode_produksi);
    		$sheet->setCellValue('C' . $row, $data->no_program);
    		$sheet->setCellValue('D' . $row, $this->metal_model->cek_posisi($data, 'd'));
    		$sheet->setCellValue('F' . $row, $this->metal_model->cek_posisi($data, 't'));
    		$sheet->setCellValue('H' . $row, $this->metal_model->cek_posisi($data, 'b'));
    		$sheet->setCellValue('J' . $row, $data->keterangan);
    		$sheet->setCellValue('K' . $row, '✔');
    		$sheet->setCellValue('L' . $row, ((int) $data->status_produksi === 1) ? '✔' : '');

    		if (!empty($data->catatan)) {
    			$catatanArray[] = $data->catatan;
    		}
    		$row++;
    	}

		// Langkah 5: shift & catatan
    	$sheet->setCellValue('C6', 'Shift : ' . implode(', ', $shiftArray));
    	$sheet->setCellValue('B59', implode(', ', $catatanArray));

		// Langkah 6: nama & QR code dari data terakhir (QR dibuat di memori, tidak disimpan)
    	$last = end($allData);

    	if (!empty($last->username)) {
    		$sheet->setCellValue('A70', $last->username);
    		$qr = $this->qr_image("Diperiksa secara digital oleh QC Inspector {$last->username} di tanggal {$last->created_at}");
    		$qr->setCoordinates('B66');
    		$qr->setWorksheet($sheet);
    	}

    	if ((int) $last->status_spv === 1) {
    		$sheet->setCellValue('J70', $last->supervisor);
    		$qr = $this->qr_image("Diverifikasi secara digital oleh Supervisor {$last->supervisor} di tanggal {$last->tgl_spv}");
    		$qr->setCoordinates('J66');
    		$qr->setWorksheet($sheet);
    	}

		// Langkah 7: kirim file ke browser
    	$writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
    	header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    	header('Content-Disposition: attachment;filename="Pemeriksaan_Metal_Detector_Report.xlsx"');
    	header('Cache-Control: max-age=0');
    	$writer->save('php://output');
    }

	// Membuat gambar QR dari teks
    private function qr_image($content)
    {
    	$qr = QrCode::create($content)
    	->setEncoding(new Encoding('UTF-8'))
    	->setErrorCorrectionLevel(new ErrorCorrectionLevelHigh())
    	->setSize(300)
    	->setMargin(10);

    	$png = (new PngWriter())->write($qr)->getString();

    	$drawing = new MemoryDrawing();
    	$drawing->setImageResource(imagecreatefromstring($png));
    	$drawing->setRenderingFunction(MemoryDrawing::RENDERING_PNG);
    	$drawing->setMimeType(MemoryDrawing::MIMETYPE_DEFAULT);
    	$drawing->setHeight(80);
    	return $drawing;
    }
}