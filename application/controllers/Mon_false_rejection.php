<?php
defined('BASEPATH') or exit('No direct script access allowed');
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\MemoryDrawing;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelHigh;

class Mon_false_rejection extends CI_Controller
{
    const MAX_BARIS_EXCEL = 18;

    public function __construct()
    {
        parent::__construct();
        $this->load->model('mon_false_rejection_model');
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
            return $this->datatable_ssr->run($this->mon_false_rejection_model, 'format_datatable_row');
        }

        $data = array('active_nav' => 'mon_false_rejection');
        $this->load->view('partials/head', $data);
        $this->load->view('mon_false_rejection/mon_false_rejection', $data);
        $this->load->view('partials/footer');
    }

    /* ===== BAGIAN 2 : TAMBAH ===== */

    public function tambah()
    {
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $username = $this->session->userdata('nama');
            $insert   = $this->mon_false_rejection_model->insert($username);

            if ($insert) {
                $this->session->set_flashdata('success_msg', 'Data Monitoring False Rejection berhasil disimpan');
            } else {
                $this->session->set_flashdata('error_msg', 'Gagal menyimpan data Monitoring False Rejection');
            }
            redirect('mon_false_rejection');
        }

        $data = array('active_nav' => 'mon_false_rejection');
        $this->load->view('partials/head', $data);
        $this->load->view('mon_false_rejection/create', $data);
        $this->load->view('partials/footer');
    }

    /* =====================================================
     * BAGIAN 3 : EDIT & UPDATE DATA
     * ===================================================== */
    // Tampilkan form edit
    public function edit($uuid)
    {
        $row = $this->mon_false_rejection_model->get_by_uuid($uuid);
        if (!$row) {
            show_404();
        }
        $izin = ((int) $row->is_audit === 1) ? 'can access audit page' : 'can access edit button';
        if (!can_access($izin)) {
            show_error('Akses ditolak!!!', 403);
        }

        $data['data'] = $row;
        $this->load->view('partials/head', $data);
        $this->load->view('mon_false_rejection/edit', $data);
        $this->load->view('partials/footer');
    }

    public function update()
    {
        if ($this->input->server('REQUEST_METHOD') !== 'POST') {
            redirect('mon_false_rejection');
        }

        $uuid = $this->input->post('uuid');
        $row  = $this->mon_false_rejection_model->get_by_uuid($uuid);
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
        ? $this->mon_false_rejection_model->update_audit($uuid)
        : $this->mon_false_rejection_model->update($uuid, $username);

        if ($ok) {
            $this->session->set_flashdata('success_msg', $is_audit
                ? 'Data Audit Monitoring False Rejection berhasil di Update'
                : 'Data Monitoring False Rejection berhasil diupdate');
            redirect($is_audit ? 'mon_false_rejection/audit' : 'mon_false_rejection');
        }

        $this->session->set_flashdata('error_msg', $is_audit
            ? 'Data Audit Monitoring False Rejection gagal di Update'
            : 'Gagal update data Monitoring False Rejection');
        redirect('mon_false_rejection/edit/' . $uuid);
    }

        // Halaman audit
    public function audit()
    {
        $this->mon_false_rejection_model->set_audit_mode(true);  

        if ($this->input->method() === 'post') {
            return $this->datatable_ssr->run($this->mon_false_rejection_model, 'format_audit_datatable_row');
        }

        $data = array('active_nav' => 'mon_false_rejection');
        $this->load->view('partials/head', $data);
        $this->load->view('mon_false_rejection/audit', $data);
        $this->load->view('partials/footer');
    }

// Dipanggil saat tombol edit di halaman audit diklik pada data yang belum punya salinan
    public function copy_to_audit($uuid)
    {
        $clone = $this->mon_false_rejection_model->copy_to_audit($uuid);
        if (!$clone) {
         $this->session->set_flashdata('error_msg', 'Gagal membuat salinan data audit.');
         redirect('mon_false_rejection/audit');
     }
     redirect('mon_false_rejection/edit/' . $clone->uuid);
 }
 /* ===== BAGIAN 4 : HAPUS (SAMPAH) & PULIHKAN ===== */

 public function hapus($uuid)
 {
    if ($this->mon_false_rejection_model->delete($uuid)) {
        $this->session->set_flashdata('success_msg', 'Data berhasil dipindah ke sampah');
    } else {
        $this->session->set_flashdata('error_msg', 'Gagal menghapus data');
    }
    redirect('mon_false_rejection');
}

public function trash()
{
        // harus dipanggil SEBELUM datatable_ssr->run()
    $this->mon_false_rejection_model->set_trash_mode(true);

    if ($this->input->method() === 'post') {
        return $this->datatable_ssr->run($this->mon_false_rejection_model, 'format_trash_row');
    }

    $data = array('active_nav' => 'mon_false_rejection');
    $this->load->view('partials/head', $data);
    $this->load->view('mon_false_rejection/trash', $data);
    $this->load->view('partials/footer');
}

public function restore($uuid)
{
    if ($this->mon_false_rejection_model->restore($uuid)) {
        $this->session->set_flashdata('success_msg', 'Data berhasil dipulihkan');
    } else {
        $this->session->set_flashdata('error_msg', 'Gagal memulihkan data');
    }
    redirect('mon_false_rejection/trash');
}

/* ===== BAGIAN 5 : RINGKASAN & HITUNG DATA BELUM ===== */

public function summary()
{
    $s = $this->mon_false_rejection_model->get_summary($this->input->get('tanggal'));
    $this->output->set_content_type('application/json')->set_output(json_encode($s));
}

    // Dipakai pop up "Setujui Semua" / "Diketahui Semua"
public function count_belum()
{
    $jenis   = $this->input->get('jenis') === 'SPV' ? 'SPV' : 'Produksi';
    $tanggal = (string) $this->input->get('tanggal');

    $this->output->set_content_type('application/json')->set_output(json_encode(array(
        'jumlah' => (int) $this->mon_false_rejection_model->count_belum($jenis, $tanggal),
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

    $ok = $this->mon_false_rejection_model->update_spv($uuid, $status, $nama);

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

    $ok = $this->mon_false_rejection_model->update_produksi($uuid, $status, $nama);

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

    $jumlah = $this->mon_false_rejection_model->update_spv_by_tanggal($tanggal, $status, $nama);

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

    $jumlah = $this->mon_false_rejection_model->update_produksi_by_tanggal($tanggal, $status, $nama);

    return $jumlah > 0
    ? $this->_json(true, $jumlah . ' Data berhasil diketahui pada tanggal ' . $tanggal)
    : $this->_json(false, 'Semua data sudah diketahui Produksi untuk tanggal ' . $tanggal);
}

/* ===== BAGIAN 7 : CETAK EXCEL (QR dibuat di memori, tidak disimpan) ===== */

public function print_multiple_excel()
{
    $selected_uuids = explode(',', (string) $this->input->get('uuids'));
    $allData = array();
    foreach ($selected_uuids as $uuid) {
        $row = $this->mon_false_rejection_model->get_by_uuid($uuid);
        if (!empty($row)) {
            $allData[] = $row;
        }
    }

    if (empty($allData)) {
        $this->session->set_flashdata('error_msg', 'Data yang dipilih tidak ditemukan');
        redirect('mon_false_rejection');
    }

    if (count($allData) > self::MAX_BARIS_EXCEL) {
        $this->session->set_flashdata('error_msg', 'Maksimal ' . self::MAX_BARIS_EXCEL . ' data per cetakan');
        redirect('mon_false_rejection');
    }

    usort($allData, function ($a, $b) {
        return strtotime($a->created_at) - strtotime($b->created_at);
    });

    $spreadsheet = IOFactory::load(FCPATH . 'assets/excel/Monitoring False Rejection.xlsx');
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setCellValue('A1', 'PT Charoen Pokphand Indonesia');

    $last = end($allData);
    $sheet->setCellValue('A7', 'Mesin : ' . ($last->mesin ?? ''));

    $row   = 12;
    $notes = array();
    foreach ($allData as $data) {
       $sheet->setCellValue('A' . $row, !empty($data->tanggal) ? date('d-m-Y', strtotime($data->tanggal)) : '');
       $sheet->setCellValue('B' . $row, $data->shift ?? '');
       $sheet->setCellValue('C' . $row, $data->nama_produk ?? '');
       $sheet->setCellValue('D' . $row, $data->kode_produksi ?? '');
       $sheet->setCellValue('E' . $row, $data->jumlah_pack_bag_tidak_lolos ?? '');
       $sheet->setCellValue('F' . $row, $data->jumlah_pack_bag_terdapat_kontaminan ?? '');
       $sheet->setCellValue('G' . $row, $data->jenis_kontaminan ?? '');
       $sheet->setCellValue('H' . $row, $data->posisi_kontaminan ?? '');
       $sheet->setCellValue('I' . $row, $data->false_rejections ?? '');
       $sheet->setCellValue('J' . $row, '✔');
       $row++;

       if (!empty($data->catatan)) {
        $notes[] = $data->catatan;
    }
}

$sheet->setCellValue('B30', implode(', ', $notes));

        // Nama penandatangan (Produksi dan SPV hanya yang sudah disetujui) + QR di memori
if (!empty($last->nama)) {
    $sheet->setCellValue('C37', $last->nama);

    $qr = $this->qr_image("Diperiksa secara digital oleh QC Inspector {$last->nama} di tanggal {$last->created_at}");
    $qr->setCoordinates('C34');
    $qr->setWorksheet($sheet);
}

if ((int) $last->status_produksi === 1 && !empty($last->produksi)) {
    $sheet->setCellValue('F37', $last->produksi);

    $qr = $this->qr_image("Diketahui secara digital oleh Foreman/Forelady Produksi {$last->produksi} di tanggal {$last->tgl_produksi}");
    $qr->setCoordinates('F34');
    $qr->setWorksheet($sheet);
}

if ((int) $last->status_spv === 1 && !empty($last->supervisor)) {
    $sheet->setCellValue('I37', $last->supervisor);

    $qr = $this->qr_image("Diverifikasi secara digital oleh Supervisor {$last->supervisor} di tanggal {$last->tgl_spv}");
    $qr->setCoordinates('I34');
    $qr->setWorksheet($sheet);
}

$writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="Mon_False_Rejection_Multiple_Report.xlsx"');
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