<?php
defined('BASEPATH') or exit('No direct script access allowed');
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\MemoryDrawing;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelHigh;

class Tidak_produk extends CI_Controller
{
    const MAX_BARIS_EXCEL = 9;
    
    public function __construct()
    {
        parent::__construct();
        $this->load->model('tidak_produk_model');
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
            return $this->datatable_ssr->run($this->tidak_produk_model, 'format_datatable_row');
        }

        $data = array('active_nav' => 'tidak_produk');
        $this->load->view('partials/head', $data);
        $this->load->view('tidak_produk/tidak_produk', $data);
        $this->load->view('partials/footer');
    }

    /* ===== BAGIAN 2 : TAMBAH ===== */

    public function tambah()
    {
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $username = $this->session->userdata('nama');
            $insert   = $this->tidak_produk_model->insert($username);

            if ($insert) {
                $this->session->set_flashdata('success_msg', 'Data Ketidaksesuaian Produk berhasil disimpan');
            } else {
                $this->session->set_flashdata('error_msg', 'Gagal menyimpan data Ketidaksesuaian Produk');
            }
            redirect('tidak_produk');
        }

        $data = array('active_nav' => 'tidak_produk');
        $this->load->view('partials/head', $data);
        $this->load->view('tidak_produk/create', $data);
        $this->load->view('partials/footer');
    }

        /* =====================================================
     * BAGIAN 3 : EDIT & UPDATE DATA
     * ===================================================== */
    // Tampilkan form edit
        public function edit($uuid)
        {
            $row = $this->tidak_produk_model->get_by_uuid($uuid);
            if (!$row) {
                show_404();
            }
            $izin = ((int) $row->is_audit === 1) ? 'can access audit page' : 'can access edit button';
            if (!can_access($izin)) {
                show_error('Akses ditolak!!!', 403);
            }

            $data['data'] = $row;
            $this->load->view('partials/head', $data);
            $this->load->view('tidak_produk/edit', $data);
            $this->load->view('partials/footer');
        }

        public function update()
        {
            if ($this->input->server('REQUEST_METHOD') !== 'POST') {
                redirect('tidak_produk');
            }

            $uuid = $this->input->post('uuid');
            $row  = $this->tidak_produk_model->get_by_uuid($uuid);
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
            ? $this->tidak_produk_model->update_audit($uuid)
            : $this->tidak_produk_model->update($uuid, $username);

            if ($ok) {
                $this->session->set_flashdata('success_msg', $is_audit
                    ? 'Data Audit Ketidaksesuaian Produk berhasil di Update'
                    : 'Data Ketidaksesuaian Produk berhasil diupdate');
                redirect($is_audit ? 'tidak_produk/audit' : 'tidak_produk');
            }

            $this->session->set_flashdata('error_msg', $is_audit
                ? 'Data Audit Ketidaksesuaian Produk gagal di Update'
                : 'Gagal update data Ketidaksesuaian Produk');
            redirect('tidak_produk/edit/' . $uuid);
        }

        // Halaman audit
        public function audit()
        {
            $this->tidak_produk_model->set_audit_mode(true);  

            if ($this->input->method() === 'post') {
                return $this->datatable_ssr->run($this->tidak_produk_model, 'format_audit_datatable_row');
            }

            $data = array('active_nav' => 'tidak_produk');
            $this->load->view('partials/head', $data);
            $this->load->view('tidak_produk/audit', $data);
            $this->load->view('partials/footer');
        }

// Dipanggil saat tombol edit di halaman audit diklik pada data yang belum punya salinan
        public function copy_to_audit($uuid)
        {
            $clone = $this->tidak_produk_model->copy_to_audit($uuid);
            if (!$clone) {
             $this->session->set_flashdata('error_msg', 'Gagal membuat salinan data audit.');
             redirect('tidak_produk/audit');
         }
         redirect('tidak_produk/edit/' . $clone->uuid);
     }

     /* ===== BAGIAN 4 : HAPUS (SAMPAH) & PULIHKAN ===== */

     public function hapus($uuid)
     {
        if ($this->tidak_produk_model->delete($uuid)) {
            $this->session->set_flashdata('success_msg', 'Data berhasil dipindah ke sampah');
        } else {
            $this->session->set_flashdata('error_msg', 'Gagal menghapus data');
        }
        redirect('tidak_produk');
    }

    public function trash()
    {
        // harus dipanggil SEBELUM datatable_ssr->run()
        $this->tidak_produk_model->set_trash_mode(true);

        if ($this->input->method() === 'post') {
            return $this->datatable_ssr->run($this->tidak_produk_model, 'format_trash_row');
        }

        $data = array('active_nav' => 'tidak_produk');
        $this->load->view('partials/head', $data);
        $this->load->view('tidak_produk/trash', $data);
        $this->load->view('partials/footer');
    }

    public function restore($uuid)
    {
        if ($this->tidak_produk_model->restore($uuid)) {
            $this->session->set_flashdata('success_msg', 'Data berhasil dipulihkan');
        } else {
            $this->session->set_flashdata('error_msg', 'Gagal memulihkan data');
        }
        redirect('tidak_produk/trash');
    }

    /* ===== BAGIAN 5 : RINGKASAN & HITUNG DATA BELUM ===== */

    public function summary()
    {
        $s = $this->tidak_produk_model->get_summary($this->input->get('tanggal'));
        $this->output->set_content_type('application/json')->set_output(json_encode($s));
    }

    public function count_belum()
    {
        $jenis   = $this->input->get('jenis') === 'SPV' ? 'SPV' : 'Produksi';
        $tanggal = (string) $this->input->get('tanggal');

        $this->output->set_content_type('application/json')->set_output(json_encode(array(
            'jumlah' => (int) $this->tidak_produk_model->count_belum($jenis, $tanggal),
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

        $ok = $this->tidak_produk_model->update_spv($uuid, $status, $nama);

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

        $ok = $this->tidak_produk_model->update_produksi($uuid, $status, $nama);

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

        $jumlah = $this->tidak_produk_model->update_spv_by_tanggal($tanggal, $status, $nama);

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

        $jumlah = $this->tidak_produk_model->update_produksi_by_tanggal($tanggal, $status, $nama);

        return $jumlah > 0
        ? $this->_json(true, $jumlah . ' Data berhasil diketahui pada tanggal ' . $tanggal)
        : $this->_json(false, 'Semua data sudah diketahui Produksi untuk tanggal ' . $tanggal);
    }

    /* ===== BAGIAN 7 : CETAK EXCEL (QR dibuat di memori) ===== */

    public function print_multiple_excel()
    {
        $selected_uuids = explode(',', (string) $this->input->get('uuids'));
        $allData = array();
        foreach ($selected_uuids as $uuid) {
            $row = $this->tidak_produk_model->get_by_uuid($uuid);
            if (!empty($row)) {
                $allData[] = $row;
            }
        }

        if (empty($allData)) {
            $this->session->set_flashdata('error_msg', 'Data yang dipilih tidak ditemukan');
            redirect('tidak_produk');
        }

        if (count($allData) > self::MAX_BARIS_EXCEL) {
            $this->session->set_flashdata('error_msg', 'Maksimal ' . self::MAX_BARIS_EXCEL . ' data per cetakan');
            redirect('tidak_produk');
        }

        usort($allData, function ($a, $b) {
            return strtotime($a->created_at) - strtotime($b->created_at);
        });

        $spreadsheet = IOFactory::load(FCPATH . 'assets/excel/Ketidaksesuaian Produk.xlsx');
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'PT Charoen Pokphand Indonesia');
        $hari = array(
            'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu',
        );
        $tglData = end($allData)->tanggal;
        if (!empty($tglData)) {
            $ts = strtotime($tglData);
            $sheet->setCellValue('A6', 'Hari / Tanggal : ' . $hari[date('l', $ts)] . ', ' . date('d m Y', $ts));
        }
        $shiftList = array();
        $row       = 10;

        foreach ($allData as $data) {
            if (!empty($data->shift) && !in_array($data->shift, $shiftList)) {
                $shiftList[] = $data->shift;
            }

            $sheet->setCellValue('B' . $row, $data->jam ?? '');
            $sheet->setCellValue('C' . $row, $data->produk ?? '');
            $sheet->setCellValue('D' . $row, $data->uraian_ketidaksesuaian ?? '');
            $sheet->setCellValue('E' . $row, $data->analisis_penyebab ?? '');
            $sheet->setCellValue('F' . $row, $data->tindakan ?? '');
            $sheet->setCellValue('G' . $row, $data->verifikasi ?? '');
            $sheet->setCellValue('H' . $row, '✔');
            $sheet->setCellValue('I' . $row, (int) $data->status_produksi === 1 ? '✔' : '');
            $row++;
        }

        $sheet->setCellValue('D6', 'Shift : ' . implode(', ', $shiftList));

        // Penandatangan Supervisor (hanya yang sudah disetujui)
        $last = end($allData);
        if ((int) $last->status_spv === 1 && !empty($last->supervisor)) {
            $sheet->setCellValue('G23', $last->supervisor);

            $qr = $this->qr_image("Diverifikasi secara digital oleh Supervisor {$last->supervisor} di tanggal {$last->tgl_spv}");
            $qr->setCoordinates('G19');
            $qr->setWorksheet($sheet);
        }

        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="tidak_produk_Multiple_Report.xlsx"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
    }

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