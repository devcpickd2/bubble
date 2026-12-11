<?php
defined('BASEPATH') or exit('No direct script access allowed');
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\MemoryDrawing;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelHigh;

class Pem_barang extends CI_Controller
{
    const MAX_BARIS_EXCEL = 20;            // baris 10 s/d 29 pada template (catatan di baris 30)

    public function __construct()
    {
        parent::__construct();
        $this->load->model('pem_barang_model');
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
            return $this->datatable_ssr->run($this->pem_barang_model, 'format_datatable_row');
        }

        $data = array('active_nav' => 'pem_barang');
        $this->load->view('partials/head', $data);
        $this->load->view('pem_barang/pem_barang', $data);
        $this->load->view('partials/footer');
    }

    /* =====================================================
     * BAGIAN 2 : TAMBAH DATA
     * ===================================================== */

    public function tambah()
    {
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $username = $this->session->userdata('nama');
            $insert   = $this->pem_barang_model->insert($username);

            if ($insert) {
                $this->session->set_flashdata('success_msg', 'Data Pemusnahan Barang/Produk berhasil disimpan');
            } else {
                $this->session->set_flashdata('error_msg', 'Gagal menyimpan data Pemusnahan Barang/Produk');
            }
            redirect('pem_barang');
        }

        $data = array('active_nav' => 'pem_barang');
        $this->load->view('partials/head', $data);
        $this->load->view('pem_barang/create', $data);
        $this->load->view('partials/footer');
    }

    /* =====================================================
     * BAGIAN 3 : EDIT & UPDATE DATA
     * Data yang sudah disetujui SPV tidak boleh diedit.
     * ===================================================== */

    public function edit($uuid)
    {
        $row = $this->pem_barang_model->get_by_uuid($uuid);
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

        $data = array('data' => $row, 'active_nav' => 'pem_barang');
        $this->load->view('partials/head', $data);
        $this->load->view('pem_barang/edit', $data);
        $this->load->view('partials/footer');
    }

    public function update()
    {
    // Hanya boleh lewat POST
        if ($this->input->server('REQUEST_METHOD') !== 'POST') {
            redirect('pem_barang');
        }

        $uuid = $this->input->post('uuid');
        if (!$uuid) {
            $this->session->set_flashdata('error_msg', 'UUID tidak ditemukan');
            redirect('pem_barang');
        }

        $row = $this->pem_barang_model->get_by_uuid($uuid);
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
        ? $this->pem_barang_model->update_audit($uuid)
        : $this->pem_barang_model->update($uuid, $username);

        if ($ok) {
            $this->session->set_flashdata('success_msg', $is_audit
                ? 'Data Audit Pemusnahan Barang / Produk berhasil di Update'
                : 'Data Pemusnahan Barang / Produk berhasil diupdate');
            redirect($is_audit ? 'pem_barang/audit' : 'pem_barang');
        }

        $this->session->set_flashdata('error_msg', $is_audit
            ? 'Data Audit Pemusnahan Barang / Produk gagal di Update'
            : 'Gagal update Pemusnahan Barang / Produk');
        redirect('pem_barang/edit/' . $uuid);
    }
    
    // Data harus ada dan belum disetujui SPV
    private function _guard_edit($row)
    {
        if (empty($row)) {
            $this->session->set_flashdata('error_msg', 'Data tidak ditemukan');
            redirect('pem_barang');
        }
        if ((int) $row->status_spv === 1) {
            $this->session->set_flashdata('error_msg', 'Data yang sudah disetujui Supervisor tidak dapat diedit');
            redirect('pem_barang');
        }
    }
         // Halaman audit
    public function audit()
    {
        $this->pem_barang_model->set_audit_mode(true);  

        if ($this->input->method() === 'post') {
            return $this->datatable_ssr->run($this->pem_barang_model, 'format_audit_datatable_row');
        }

        $data = array('active_nav' => 'pem_barang');
        $this->load->view('partials/head', $data);
        $this->load->view('pem_barang/audit', $data);
        $this->load->view('partials/footer');
    }

// Dipanggil saat tombol edit di halaman audit diklik pada data yang belum punya salinan
    public function copy_to_audit($uuid)
    {
        $clone = $this->pem_barang_model->copy_to_audit($uuid);
        if (!$clone) {
         $this->session->set_flashdata('error_msg', 'Gagal membuat salinan data audit.');
         redirect('pem_barang/audit');
     }
     redirect('pem_barang/edit/' . $clone->uuid);
 }

    /* =====================================================
     * BAGIAN 4 : HAPUS (SAMPAH) & PULIHKAN
     * ===================================================== */

    public function hapus($uuid)
    {
        if ($this->pem_barang_model->delete($uuid)) {
            $this->session->set_flashdata('success_msg', 'Data berhasil dipindah ke sampah');
        } else {
            $this->session->set_flashdata('error_msg', 'Gagal menghapus data');
        }
        redirect('pem_barang');
    }

    public function trash()
    {
        // harus dipanggil SEBELUM datatable_ssr->run()
        $this->pem_barang_model->set_trash_mode(true);

        if ($this->input->method() === 'post') {
            return $this->datatable_ssr->run($this->pem_barang_model, 'format_trash_row');
        }

        $data = array('active_nav' => 'pem_barang');
        $this->load->view('partials/head', $data);
        $this->load->view('pem_barang/trash', $data);
        $this->load->view('partials/footer');
    }

    public function restore($uuid)
    {
        if ($this->pem_barang_model->restore($uuid)) {
            $this->session->set_flashdata('success_msg', 'Data berhasil dipulihkan');
        } else {
            $this->session->set_flashdata('error_msg', 'Gagal memulihkan data');
        }
        redirect('pem_barang/trash');
    }

    /* =====================================================
     * BAGIAN 5 : RINGKASAN & HITUNG DATA BELUM
     * ===================================================== */

    public function summary()
    {
        $s = $this->pem_barang_model->get_summary($this->input->get('tanggal'));
        $this->output->set_content_type('application/json')->set_output(json_encode($s));
    }

    // Dipakai pop up "Setujui Semua"
    public function count_belum()
    {
        $tanggal = (string) $this->input->get('tanggal');

        $this->output->set_content_type('application/json')->set_output(json_encode(array(
            'jumlah' => (int) $this->pem_barang_model->count_belum($tanggal),
        )));
    }

    /* =====================================================
     * BAGIAN 6 : PERSETUJUAN SPV (SATU DATA & MULTI PER TANGGAL)
     * Status: 0 = belum, 1 = disetujui, 2 = tidak disetujui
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

    // Persetujuan Supervisor (satu data)
    public function verifikasi_spv()
    {
        $uuid   = $this->input->post('uuid');
        $status = (int) $this->input->post('status');
        $nama   = $this->session->userdata('nama');

        if ($status !== 1 && $status !== 2) {
            return $this->_json(false, 'Status tidak valid');
        }

        $ok = $this->pem_barang_model->update_spv($uuid, $status, $nama);

        return $ok
        ? $this->_json(true, 'Status Supervisor berhasil disimpan')
        : $this->_json(false, 'Gagal menyimpan verifikasi SPV');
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

        $jumlah = $this->pem_barang_model->update_spv_by_tanggal($tanggal, $status, $nama);
        $kata   = ($status === 1) ? 'disetujui' : 'ditandai tidak disetujui';

        return $jumlah > 0
        ? $this->_json(true, $jumlah . ' data berhasil ' . $kata . ' Supervisor pada tanggal ' . $tanggal)
        : $this->_json(false, 'Tidak ada data yang perlu diverifikasi Supervisor untuk tanggal ' . $tanggal);
    }

    /* =====================================================
     * BAGIAN 7 : CETAK EXCEL (QR dibuat di memori, tidak disimpan)
     * Template: baris data 10-29 | QR baris 48 | nama baris 52
     * ===================================================== */

    public function print_multiple_excel()
    {
        // Langkah 1: ambil data berdasarkan uuid yang dicentang
        $selected_uuids = array_filter(array_map('trim', explode(',', (string) $this->input->get('uuids'))));
        $allData = array();
        foreach ($selected_uuids as $uuid) {
            $row = $this->pem_barang_model->get_by_uuid($uuid);
            if (!empty($row)) {
                $allData[] = $row;
            }
        }

        if (empty($allData)) {
            $this->session->set_flashdata('error_msg', 'Data yang dipilih tidak ditemukan');
            redirect('pem_barang');
        }
        if (count($allData) > self::MAX_BARIS_EXCEL) {
            $this->session->set_flashdata('error_msg', 'Maksimal ' . self::MAX_BARIS_EXCEL . ' data per cetakan');
            redirect('pem_barang');
        }

        // Langkah 2: urutkan dari yang paling lama
        usort($allData, function ($a, $b) {
            return strtotime($a->created_at) - strtotime($b->created_at);
        });

        // Langkah 3: buka template Excel
        $spreadsheet = IOFactory::load(FCPATH . 'assets/excel/Pemusnahan Barang atau Produk.xlsx');
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'PT Charoen Pokphand Indonesia');

             // Langkah 4: isi baris data (mulai baris 10)
        $hari = array(
            'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu',
        );
        $tglData = end($allData)->tanggal;
        if (!empty($tglData)) {
            $ts = strtotime($tglData);
            $sheet->setCellValue('A6', 'Hari / Tanggal : ' . $hari[date('l', $ts)] . ', ' . date('d m Y', $ts));
        }

        $startRow   = 10;
        $catatanAll = array();

        foreach ($allData as $index => $data) {
            $row = $startRow + $index;
            $sheet->setCellValue('A' . $row, $index + 1);
            $sheet->setCellValue('B' . $row, $data->nama_produk ?? '');
            $sheet->setCellValue('D' . $row, $data->kode_produksi ?? '');
            $sheet->setCellValue('G' . $row, $data->kode_exp ?? '');
            $sheet->setCellValue('I' . $row, $data->analisa_masalah ?? '');
            $sheet->setCellValue('O' . $row, $data->keterangan ?? '');

            if (!empty($data->catatan)) {
                $catatanAll[] = $data->catatan;
            }
        }

        $sheet->setCellValue('B30', implode(', ', $catatanAll));

        // Langkah 5: nama penandatangan (SPV hanya bila sudah disetujui)
        $last = end($allData);

        if (!empty($last->nama)) {
            $sheet->setCellValue('B52', $last->nama);
        }
        if ((int) $last->status_spv === 1 && !empty($last->supervisor)) {
            $sheet->setCellValue('M52', $last->supervisor);
        }

        // Langkah 6: QR code dari data terakhir (dibuat di memori, tidak disimpan)
        if (!empty($last->nama)) {
            $qr = $this->qr_image("Diperiksa secara digital oleh QC Inspector {$last->nama} di tanggal {$last->created_at}");
            $qr->setCoordinates('B48');
            $qr->setWorksheet($sheet);
        }

        if ((int) $last->status_spv === 1) {
            $qr = $this->qr_image("Diverifikasi secara digital oleh Supervisor {$last->supervisor} di tanggal {$last->tgl_spv}");
            $qr->setCoordinates('M48');
            $qr->setWorksheet($sheet);
        }

        // Langkah 7: kirim file ke browser
        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="pem_barang_Multiple_Report.xlsx"');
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
        $drawing->setHeight(50);
        return $drawing;
    }
}