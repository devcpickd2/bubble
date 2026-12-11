<?php
defined('BASEPATH') or exit('No direct script access allowed');
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\MemoryDrawing;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelHigh;

class Retain_sample_report extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('retain_sample_report_model');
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
            return $this->datatable_ssr->run($this->retain_sample_report_model, 'format_datatable_row');
        }

        $data = array('active_nav' => 'retain_sample_report');
        $this->load->view('partials/head', $data);
        $this->load->view('retain_sample_report/retain_sample_report', $data);
        $this->load->view('partials/footer');
    }

    /* ===== BAGIAN 2 : TAMBAH ===== */

    public function tambah()
    {
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $username = $this->session->userdata('nama');
            $insert   = $this->retain_sample_report_model->insert($username);

            if ($insert) {
                $this->session->set_flashdata('success_msg', 'Data Retain Sample Report berhasil disimpan');
            } else {
                $this->session->set_flashdata('error_msg', 'Gagal menyimpan data Retain Sample Report');
            }
            redirect('retain_sample_report');
        }

        $data = array('active_nav' => 'retain_sample_report');
        $this->load->view('partials/head', $data);
        $this->load->view('retain_sample_report/create', $data);
        $this->load->view('partials/footer');
    }

       /* =====================================================
     * BAGIAN 3 : EDIT & UPDATE DATA
     * ===================================================== */
    // Tampilkan form edit
       public function edit($uuid)
       {
        $row = $this->retain_sample_report_model->get_by_uuid($uuid);
        if (!$row) {
            show_404();
        }
        $izin = ((int) $row->is_audit === 1) ? 'can access audit page' : 'can access edit button';
        if (!can_access($izin)) {
            show_error('Akses ditolak!!!', 403);
        }

        $data['data'] = $row;
        $this->load->view('partials/head', $data);
        $this->load->view('retain_sample_report/edit', $data);
        $this->load->view('partials/footer');
    }

    public function update()
    {
        if ($this->input->server('REQUEST_METHOD') !== 'POST') {
            redirect('retain_sample_report');
        }

        $uuid = $this->input->post('uuid');
        $row  = $this->retain_sample_report_model->get_by_uuid($uuid);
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
        ? $this->retain_sample_report_model->update_audit($uuid)
        : $this->retain_sample_report_model->update($uuid, $username);

        if ($ok) {
            $this->session->set_flashdata('success_msg', $is_audit
                ? 'Data Audit Retain Sample Report berhasil di Update'
                : 'Data Retain Sample Report berhasil diupdate');
            redirect($is_audit ? 'retain_sample_report/audit' : 'retain_sample_report');
        }

        $this->session->set_flashdata('error_msg', $is_audit
            ? 'Data Audit Retain Sample Report gagal di Update'
            : 'Gagal update data Retain Sample Report');
        redirect('retain_sample_report/edit/' . $uuid);
    }

        // Halaman audit
    public function audit()
    {
        $this->retain_sample_report_model->set_audit_mode(true);  

        if ($this->input->method() === 'post') {
            return $this->datatable_ssr->run($this->retain_sample_report_model, 'format_audit_datatable_row');
        }

        $data = array('active_nav' => 'retain_sample_report');
        $this->load->view('partials/head', $data);
        $this->load->view('retain_sample_report/audit', $data);
        $this->load->view('partials/footer');
    }

// Dipanggil saat tombol edit di halaman audit diklik pada data yang belum punya salinan
    public function copy_to_audit($uuid)
    {
        $clone = $this->retain_sample_report_model->copy_to_audit($uuid);
        if (!$clone) {
           $this->session->set_flashdata('error_msg', 'Gagal membuat salinan data audit.');
           redirect('retain_sample_report/audit');
       }
       redirect('retain_sample_report/edit/' . $clone->uuid);
   }

   /* ===== BAGIAN 4 : HAPUS (SAMPAH) & PULIHKAN ===== */

   public function hapus($uuid)
   {
    if ($this->retain_sample_report_model->delete($uuid)) {
        $this->session->set_flashdata('success_msg', 'Data berhasil dipindah ke sampah');
    } else {
        $this->session->set_flashdata('error_msg', 'Gagal menghapus data');
    }
    redirect('retain_sample_report');
}

public function trash()
{
        // harus dipanggil SEBELUM datatable_ssr->run()
    $this->retain_sample_report_model->set_trash_mode(true);

    if ($this->input->method() === 'post') {
        return $this->datatable_ssr->run($this->retain_sample_report_model, 'format_trash_row');
    }

    $data = array('active_nav' => 'retain_sample_report');
    $this->load->view('partials/head', $data);
    $this->load->view('retain_sample_report/trash', $data);
    $this->load->view('partials/footer');
}

public function restore($uuid)
{
    if ($this->retain_sample_report_model->restore($uuid)) {
        $this->session->set_flashdata('success_msg', 'Data berhasil dipulihkan');
    } else {
        $this->session->set_flashdata('error_msg', 'Gagal memulihkan data');
    }
    redirect('retain_sample_report/trash');
}

/* ===== BAGIAN 5 : RINGKASAN & HITUNG DATA BELUM ===== */

public function summary()
{
    $s = $this->retain_sample_report_model->get_summary($this->input->get('tanggal'));
    $this->output->set_content_type('application/json')->set_output(json_encode($s));
}

    // Dipakai pop up "Setujui Semua"
public function count_belum()
{
    $tanggal = (string) $this->input->get('tanggal');

    $this->output->set_content_type('application/json')->set_output(json_encode(array(
        'jumlah' => (int) $this->retain_sample_report_model->count_belum($tanggal),
    )));
}

/* ===== BAGIAN 6 : VERIFIKASI SPV (0 = Created, 1 = Verified, 2 = Not Verified) ===== */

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

    $ok = $this->retain_sample_report_model->update_spv($uuid, $status, $nama);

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

    $jumlah = $this->retain_sample_report_model->update_spv_by_tanggal($tanggal, $status, $nama);

    return $jumlah > 0
    ? $this->_json(true, $jumlah . ' Data berhasil disetujui Supervisor pada tanggal ' . $tanggal)
    : $this->_json(false, 'Semua data sudah disetujui Supervisor untuk tanggal ' . $tanggal);
}

/* ===== BAGIAN 7 : CETAK EXCEL ===== */

public function print_multiple_excel()
{
    $selected_uuids = explode(',', (string) $this->input->get('uuids'));
    $allData = array();
    foreach ($selected_uuids as $uuid) {
        $row = $this->retain_sample_report_model->get_by_uuid($uuid);
        if (!empty($row)) {
            $allData[] = $row;
        }
    }

    if (empty($allData)) {
        $this->session->set_flashdata('error_msg', 'Data yang dipilih tidak ditemukan');
        redirect('retain_sample_report');
    }

    usort($allData, function ($a, $b) {
        return strtotime($a->created_at) - strtotime($b->created_at);
    });

    $spreadsheet = IOFactory::load(FCPATH . 'assets/excel/Retain Sample Report.xlsx');
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setCellValue('A1', 'PT Charoen Pokphand Indonesia');

               // Header diambil dari data terakhir
    $last = end($allData);
    $sheet->setCellValue('D7', $last->sample_type ?? '');
    $sheet->setCellValue('D8', !empty($last->collection_date) ? date('d-m-Y', strtotime($last->collection_date)) : '');
    $sheet->setCellValue('C10', ($last->sample_storage_dry == '✔') ? '✔' : '');
    $sheet->setCellValue('E10', ($last->sample_storage_other == '✔') ? '✔' : '');

    $row   = 14;
    $notes = array();
    foreach ($allData as $index => $data) {
        $sheet->setCellValue('A' . $row, $index + 1);
        $sheet->setCellValue('B' . $row, $data->description ?? '');
        $sheet->setCellValue('D' . $row, $data->production_code ?? '');
        $sheet->setCellValue('F' . $row, $data->best_before ?? '');
        $sheet->setCellValue('G' . $row, $data->quantity_g ?? '');
        $sheet->setCellValue('H' . $row, $data->remarks ?? '');
        $row++;

        if (!empty($data->note)) {
            $notes[] = $data->note;
        }
    }

    $sheet->setCellValue('B55', implode(', ', $notes));

        // Nama & QR Supervisor (dari data terakhir, hanya jika sudah disetujui SPV; QR dibuat di memori)
    if ((int) $last->status_spv === 1 && !empty($last->supervisor)) {
        $sheet->setCellValue('H67', $last->supervisor);

        $qr = $this->qr_image("Diverifikasi secara digital oleh Supervisor {$last->supervisor} di tanggal {$last->tgl_spv}");
        $qr->setCoordinates('H62');
        $qr->setWorksheet($sheet);
    }

    $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="retain_sample_report_Multiple_Report.xlsx"');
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