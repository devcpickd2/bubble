<?php
defined('BASEPATH') or exit('No direct script access allowed');
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\MemoryDrawing;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelHigh;

class Data_release extends CI_Controller
{
    const MAX_BARIS_EXCEL = 27;            // baris 8 s/d 34 pada template (QR mulai baris 35)

    public function __construct()
    {
        parent::__construct();
        $this->load->model('data_release_model');
        $this->load->model('login_model');
        $this->load->library('form_validation');
        $this->load->library('datatable_ssr');

        // Harus login dulu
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

    /* =====================================================
     * BAGIAN 1 : HALAMAN INDEX
     * ===================================================== */

    public function index()
    {
        // Request dari DataTables (POST) -> kirim JSON
        if ($this->input->method() === 'post') {
            return $this->datatable_ssr->run($this->data_release_model, 'format_datatable_row');
        }

        $data = array('active_nav' => 'data_release');
        $this->load->view('partials/head', $data);
        $this->load->view('data_release/data_release', $data);
        $this->load->view('partials/footer');
    }

    /* =====================================================
     * BAGIAN 2 : TAMBAH DATA
     * ===================================================== */

    public function tambah()
    {
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $username = $this->session->userdata('nama');
            $insert   = $this->data_release_model->insert($username);

            if ($insert) {
                $this->session->set_flashdata('success_msg', 'Data Release Packing berhasil disimpan');
            } else {
                $this->session->set_flashdata('error_msg', 'Gagal menyimpan Data Release Packing');
            }
            redirect('data_release');
        }

        $data = array('active_nav' => 'data_release');
        $this->load->view('partials/head', $data);
        $this->load->view('data_release/create', $data);
        $this->load->view('partials/footer');
    }

    /* =====================================================
     * BAGIAN 3 : EDIT & UPDATE DATA
     * Data yang sudah disetujui SPV tidak boleh diedit.
     * ===================================================== */

    public function edit($uuid)
    {
        $row = $this->data_release_model->get_by_uuid($uuid);
        if (!$row) {
            show_404();
        }

        $is_audit = ((int) $row->is_audit === 1);
        if ($is_audit) {
            if (!can_access('can access audit page')) {
                show_error('Akses ditolak!!!', 403);
            }
        } else {
            if (!can_access('can access edit button')) {
                show_error('Akses ditolak!!!', 403);
            }
            $this->_guard_edit($row);
        }

        $data = array('data' => $row, 'active_nav' => 'data_release');
        $this->load->view('partials/head', $data);
        $this->load->view('data_release/edit', $data);
        $this->load->view('partials/footer');
    }

    public function update()
    {
    // Hanya boleh lewat POST
        if ($this->input->server('REQUEST_METHOD') !== 'POST') {
            redirect('data_release');
        }

        $uuid = $this->input->post('uuid');
        if (!$uuid) {
            $this->session->set_flashdata('error_msg', 'UUID tidak ditemukan');
            redirect('data_release');
        }

        $row = $this->data_release_model->get_by_uuid($uuid);
        if (!$row) {
            show_404();
        }

        $is_audit = ((int) $row->is_audit === 1);
        if ($is_audit) {
            if (!can_access('can access audit page')) {
                show_error('Akses ditolak!!!', 403);
            }
        } else {
            $this->_guard_edit($row);
        }

        $username = $this->session->userdata('nama');
        $ok = $is_audit
        ? $this->data_release_model->update_audit($uuid)
        : $this->data_release_model->update($uuid, $username);

        if ($ok) {
            $this->session->set_flashdata('success_msg', $is_audit
                ? 'Data Audit Release Packing berhasil di Update'
                : 'Data Release Packing berhasil diupdate');
            redirect($is_audit ? 'data_release/audit' : 'data_release');
        }

        $this->session->set_flashdata('error_msg', $is_audit
            ? 'Data Audit Release Packing gagal di Update'
            : 'Gagal update Data Release Packing');
        redirect('data_release/edit/' . $uuid);
    }
    
    // Data harus ada dan belum disetujui SPV
    private function _guard_edit($row)
    {
        if (empty($row)) {
            $this->session->set_flashdata('error_msg', 'Data tidak ditemukan');
            redirect('data_release');
        }
        if ((int) $row->status_spv === 1) {
            $this->session->set_flashdata('error_msg', 'Data yang sudah disetujui Supervisor tidak dapat diedit');
            redirect('data_release');
        }
    }
         // Halaman audit
    public function audit()
    {
        $this->data_release_model->set_audit_mode(true);  

        if ($this->input->method() === 'post') {
            return $this->datatable_ssr->run($this->data_release_model, 'format_audit_datatable_row');
        }

        $data = array('active_nav' => 'data_release');
        $this->load->view('partials/head', $data);
        $this->load->view('data_release/audit', $data);
        $this->load->view('partials/footer');
    }

// Dipanggil saat tombol edit di halaman audit diklik pada data yang belum punya salinan
    public function copy_to_audit($uuid)
    {
        $clone = $this->data_release_model->copy_to_audit($uuid);
        if (!$clone) {
           $this->session->set_flashdata('error_msg', 'Gagal membuat salinan data audit.');
           redirect('data_release/audit');
       }
       redirect('data_release/edit/' . $clone->uuid);
   }

    /* =====================================================
     * BAGIAN 4 : HAPUS (SAMPAH) & PULIHKAN
     * ===================================================== */

    public function hapus($uuid)
    {
        if ($this->data_release_model->delete($uuid)) {
            $this->session->set_flashdata('success_msg', 'Data berhasil dipindah ke sampah');
        } else {
            $this->session->set_flashdata('error_msg', 'Gagal menghapus data');
        }
        redirect('data_release');
    }

    public function trash()
    {
        // harus dipanggil SEBELUM datatable_ssr->run()
        $this->data_release_model->set_trash_mode(true);

        if ($this->input->method() === 'post') {
            return $this->datatable_ssr->run($this->data_release_model, 'format_trash_row');
        }

        $data = array('active_nav' => 'data_release');
        $this->load->view('partials/head', $data);
        $this->load->view('data_release/trash', $data);
        $this->load->view('partials/footer');
    }

    public function restore($uuid)
    {
        if ($this->data_release_model->restore($uuid)) {
            $this->session->set_flashdata('success_msg', 'Data berhasil dipulihkan');
        } else {
            $this->session->set_flashdata('error_msg', 'Gagal memulihkan data');
        }
        redirect('data_release/trash');
    }

    /* =====================================================
     * BAGIAN 5 : RINGKASAN & HITUNG DATA BELUM
     * ===================================================== */

    public function summary()
    {
        $s = $this->data_release_model->get_summary($this->input->get('tanggal'));
        $this->output->set_content_type('application/json')->set_output(json_encode($s));
    }

    // Dipakai pop up "Setujui Semua" / "Diketahui Semua"
    public function count_belum()
    {
        $jenis   = $this->input->get('jenis') === 'SPV' ? 'SPV' : 'Produksi';
        $tanggal = (string) $this->input->get('tanggal');

        $this->output->set_content_type('application/json')->set_output(json_encode(array(
            'jumlah' => (int) $this->data_release_model->count_belum($jenis, $tanggal),
        )));
    }

    /* =====================================================
     * BAGIAN 6 : VERIFIKASI (SATU DATA & MULTI PER TANGGAL)
     * Status: 0 = belum, 1 = ya, 2 = tidak
     * ===================================================== */

    private function _json($ok, $message)
    {
        $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode(array(
            'status'  => (bool) $ok,
            'message' => $message,
        )));
    }

    // Persetujuan Supervisor (satu data) - Produksi harus sudah "Diketahui"
    public function verifikasi_spv()
    {
        $uuid   = $this->input->post('uuid');
        $status = (int) $this->input->post('status');
        $nama   = $this->session->userdata('nama');

        if ($status !== 1 && $status !== 2) {
            return $this->_json(false, 'Status tidak valid');
        }

        $ok = $this->data_release_model->update_spv($uuid, $status, $nama);

        return $ok
        ? $this->_json(true, 'Status Supervisor berhasil disimpan')
        : $this->_json(false, 'Gagal menyimpan verifikasi SPV (pastikan Produksi sudah mengetahui)');
    }

    // Diketahui Produksi (satu data)
    public function verifikasi_produksi()
    {
        $uuid   = $this->input->post('uuid');
        $status = (int) $this->input->post('status');
        $nama   = $this->session->userdata('nama');

        if ($status !== 1 && $status !== 2) {
            return $this->_json(false, 'Status tidak valid');
        }

        $ok = $this->data_release_model->update_produksi($uuid, $status, $nama);

        return $ok
        ? $this->_json(true, 'Status Produksi berhasil disimpan')
        : $this->_json(false, 'Gagal menyimpan verifikasi Produksi');
    }

    // Persetujuan Supervisor untuk semua data pada satu tanggal
    public function verifikasi_multi_spv()
    {
        $tanggal = (string) $this->input->post('tanggal');
        $status  = (int) $this->input->post('status');
        $nama    = $this->session->userdata('nama');

        if (empty($tanggal) || ($status !== 1 && $status !== 2)) {
            return $this->_json(false, 'Tanggal atau status tidak valid');
        }

        $jumlah = $this->data_release_model->update_spv_by_tanggal($tanggal, $status, $nama);
        $kata   = ($status === 1) ? 'disetujui' : 'ditandai tidak disetujui';

        return $jumlah > 0
        ? $this->_json(true, $jumlah . ' data berhasil ' . $kata . ' Supervisor pada tanggal ' . $tanggal)
        : $this->_json(false, 'Tidak ada data yang perlu diverifikasi Supervisor untuk tanggal ' . $tanggal);
    }

    // Diketahui Produksi untuk semua data pada satu tanggal
    public function verifikasi_multi_produksi()
    {
        $tanggal = (string) $this->input->post('tanggal');
        $status  = (int) $this->input->post('status');
        $nama    = $this->session->userdata('nama');

        if (empty($tanggal) || ($status !== 1 && $status !== 2)) {
            return $this->_json(false, 'Tanggal atau status tidak valid');
        }

        $jumlah = $this->data_release_model->update_produksi_by_tanggal($tanggal, $status, $nama);
        $kata   = ($status === 1) ? 'diketahui' : 'ditandai tidak diketahui';

        return $jumlah > 0
        ? $this->_json(true, $jumlah . ' data berhasil ' . $kata . ' Produksi pada tanggal ' . $tanggal)
        : $this->_json(false, 'Tidak ada data yang perlu diverifikasi Produksi untuk tanggal ' . $tanggal);
    }

    /* =====================================================
     * BAGIAN 7 : CETAK EXCEL (QR dibuat di memori, tidak disimpan)
     * Template: baris data 8-34 | QR baris 35 | nama baris 40
     * ===================================================== */

    public function print_multiple_excel()
    {
        // Langkah 1: ambil data berdasarkan uuid yang dicentang
        $selected_uuids = array_filter(array_map('trim', explode(',', (string) $this->input->get('uuids'))));
        $allData = array();
        foreach ($selected_uuids as $uuid) {
            $row = $this->data_release_model->get_by_uuid($uuid);
            if (!empty($row)) {
                $allData[] = $row;
            }
        }

        if (empty($allData)) {
            $this->session->set_flashdata('error_msg', 'Data yang dipilih tidak ditemukan');
            redirect('data_release');
        }
        if (count($allData) > self::MAX_BARIS_EXCEL) {
            $this->session->set_flashdata('error_msg', 'Maksimal ' . self::MAX_BARIS_EXCEL . ' data per cetakan');
            redirect('data_release');
        }

        // Langkah 2: urutkan dari yang paling lama
        usort($allData, function ($a, $b) {
            return strtotime($a->created_at) - strtotime($b->created_at);
        });

        // Langkah 3: buka template Excel
        $spreadsheet = IOFactory::load(FCPATH . 'assets/excel/Data Release Packing.xlsx');
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'PT Charoen Pokphand Indonesia');

        // Langkah 4: isi baris data (mulai baris 8)
        $hari = array(
            'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu',
        );
        $tglData = end($allData)->tanggal;
        if (!empty($tglData)) {
            $ts = strtotime($tglData);
            $sheet->setCellValue('A6', 'Hari / Tanggal : ' . $hari[date('l', $ts)] . ', ' . date('d m Y', $ts));
        }

        $startRow = 8;

        foreach ($allData as $index => $data) {
            $row = $startRow + $index;
            $sheet->setCellValue('B' . $row, $data->nama_produk ?? '');
            $sheet->setCellValue('C' . $row, $data->kode_produksi ?? '');
            $sheet->setCellValue('D' . $row, $data->best_before ?? '');
            $sheet->setCellValue('E' . $row, $data->jumlah ?? '');
            $sheet->setCellValue('F' . $row, $data->keterangan ?? '');
        }

        // Langkah 5: nama penandatangan (hanya yang sudah disetujui)
        $last = end($allData);

        if (!empty($last->nama)) {
            $sheet->setCellValue('A40', $last->nama);
        }
        if ((int) $last->status_spv === 1 && !empty($last->supervisor)) {
            $sheet->setCellValue('E40', $last->supervisor);
        }

        // Langkah 6: QR code dari data terakhir (dibuat di memori, tidak disimpan)
        if (!empty($last->nama)) {
            $qr = $this->qr_image("Diperiksa secara digital oleh QC Inspector {$last->nama} di tanggal {$last->created_at}");
            $qr->setCoordinates('A35');
            $qr->setWorksheet($sheet);
        }

        if ((int) $last->status_spv === 1) {
            $qr = $this->qr_image("Diverifikasi secara digital oleh Supervisor {$last->supervisor} di tanggal {$last->tgl_spv}");
            $qr->setCoordinates('E35');
            $qr->setWorksheet($sheet);
        }

        // Langkah 7: kirim file ke browser
        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="data_release_Multiple_Report.xlsx"');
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