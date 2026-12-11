<?php
defined('BASEPATH') or exit('No direct script access allowed');
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\MemoryDrawing;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelHigh;

class Pem_pengayakan extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('pem_pengayakan_model');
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
            return $this->datatable_ssr->run($this->pem_pengayakan_model, 'format_datatable_row');
        }

        $data = array('active_nav' => 'pem_pengayakan');
        $this->load->view('partials/head', $data);
        $this->load->view('pem_pengayakan/pem_pengayakan', $data);
        $this->load->view('partials/footer');
    }

    /* =====================================================
     * BAGIAN 2 : TAMBAH DATA
     * ===================================================== */

    public function tambah()
    {
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $username = $this->session->userdata('nama');
            $insert   = $this->pem_pengayakan_model->insert($username);

            if ($insert) {
                $this->session->set_flashdata('success_msg', 'Data Pemeriksaan Pengayakan berhasil disimpan');
            } else {
                $this->session->set_flashdata('error_msg', 'Gagal menyimpan data Pemeriksaan Pengayakan');
            }
            redirect('pem_pengayakan');
        }

        $data = array(
            'pem_pengayakan' => $this->pem_pengayakan_model->get_all(),
            'active_nav'     => 'pem_pengayakan',
        );
        $this->load->view('partials/head', $data);
        $this->load->view('pem_pengayakan/create', $data);
        $this->load->view('partials/footer');
    }

    /* =====================================================
     * BAGIAN 3 : EDIT & UPDATE DATA
     * ===================================================== */

    public function edit($uuid)
    {
        $row = $this->pem_pengayakan_model->get_by_uuid($uuid);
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
            $map = ['✔' => 'Oke', '✘' => 'Tidak Oke'];

            foreach ($this->Master_audit_model->get_active_by_form('pem_pengayakan') as $rule) {
                $f = $rule->field_name;
                if (!property_exists($row, $f)) {
                    continue;
                }

                $now  = trim((string) $row->$f);
                $now  = $map[$now] ?? $now;
                $std  = (string) $rule->standard_value;
                $sama = is_numeric($std)
                ? (is_numeric($now) && (float) $now === (float) $std)
                : $now === $std;

                if (!$sama) {
                    $audit_diubah[$f] = ['dari' => $now !== '' ? $now : 'Belum diisi', 'ke' => $std];
                    $row->$f = $std;
                }
            }
        }

        $data['data']         = $row;
        $data['audit_diubah'] = $audit_diubah;
        $this->load->view('partials/head', $data);
        $this->load->view('pem_pengayakan/edit', $data);
        $this->load->view('partials/footer');
    }


    public function update()
    {
        if ($this->input->server('REQUEST_METHOD') !== 'POST') {
            redirect('pem_pengayakan');
        }

        $uuid = $this->input->post('uuid');
        $row  = $this->pem_pengayakan_model->get_by_uuid($uuid);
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
        ? $this->pem_pengayakan_model->update_audit($uuid)
        : $this->pem_pengayakan_model->update($uuid, $username);

        if ($ok) {
            $this->session->set_flashdata('success_msg', $is_audit
                ? 'Data Audit Pemeriksaan Pengayakan berhasil di Update'
                : 'Data Pemeriksaan Pengayakan berhasil diupdate');
            redirect($is_audit ? 'pem_pengayakan/audit' : 'pem_pengayakan');
        }

        $this->session->set_flashdata('error_msg', $is_audit
            ? 'Data Audit Pemeriksaan Pengayakan gagal di Update'
            : 'Gagal update data Pemeriksaan Pengayakan Produksi');
        redirect('pem_pengayakan/edit/' . $uuid);
    }

            // Halaman audit
    public function audit()
    {
        $this->pem_pengayakan_model->set_audit_mode(true);  

        if ($this->input->method() === 'post') {
            return $this->datatable_ssr->run($this->pem_pengayakan_model, 'format_audit_datatable_row');
        }

        $data = array('active_nav' => 'pem_pengayakan');
        $this->load->view('partials/head', $data);
        $this->load->view('pem_pengayakan/audit', $data);
        $this->load->view('partials/footer');
    }

// Dipanggil saat tombol edit di halaman audit diklik pada data yang belum punya salinan
    public function copy_to_audit($uuid)
    {
        $clone = $this->pem_pengayakan_model->copy_to_audit($uuid);
        if (!$clone) {
         $this->session->set_flashdata('error_msg', 'Gagal membuat salinan data audit.');
         redirect('pem_pengayakan/audit');
     }
     redirect('pem_pengayakan/edit/' . $clone->uuid);
 }

    /* =====================================================
     * BAGIAN 4 : HAPUS (SAMPAH) & PULIHKAN
     * ===================================================== */

    public function hapus($uuid)
    {
        if ($this->pem_pengayakan_model->delete($uuid)) {
            $this->session->set_flashdata('success_msg', 'Data berhasil dipindah ke sampah');
        } else {
            $this->session->set_flashdata('error_msg', 'Gagal menghapus data');
        }
        redirect('pem_pengayakan');
    }

    public function trash()
    {
        // harus dipanggil SEBELUM datatable_ssr->run()
        $this->pem_pengayakan_model->set_trash_mode(true);

        if ($this->input->method() === 'post') {
            return $this->datatable_ssr->run($this->pem_pengayakan_model, 'format_trash_row');
        }

        $data = array('active_nav' => 'pem_pengayakan');
        $this->load->view('partials/head', $data);
        $this->load->view('pem_pengayakan/trash', $data);
        $this->load->view('partials/footer');
    }

    public function restore($uuid)
    {
        if ($this->pem_pengayakan_model->restore($uuid)) {
            $this->session->set_flashdata('success_msg', 'Data berhasil dipulihkan');
        } else {
            $this->session->set_flashdata('error_msg', 'Gagal memulihkan data');
        }
        redirect('pem_pengayakan/trash');
    }

    /* =====================================================
     * BAGIAN 5 : RINGKASAN & HITUNG DATA BELUM
     * ===================================================== */

    public function summary()
    {
        $s = $this->pem_pengayakan_model->get_summary($this->input->get('tanggal'));
        $this->output->set_content_type('application/json')->set_output(json_encode($s));
    }

    // Dipakai pop up "Diketahui Semua"
    public function count_belum()
    {
        $tanggal = (string) $this->input->get('tanggal');
        $jenis   = ($this->input->get('jenis') === 'spv') ? 'spv' : 'produksi';

        $this->output->set_content_type('application/json')->set_output(json_encode(array(
            'jumlah' => (int) $this->pem_pengayakan_model->count_belum($tanggal, $jenis),
        )));
    }

    /* =====================================================
     * BAGIAN 6 : VERIFIKASI PRODUKSI (SATU DATA & MULTI PER TANGGAL)
     * Status: 0 = Belum, 1 = Diketahui, 2 = Tidak Diketahui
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

    // Diketahui Produksi (satu data)
    public function verifikasi_produksi()
    {
        $uuid   = $this->input->post('uuid');
        $status = (int) $this->input->post('status');
        $nama   = $this->session->userdata('nama');

        if ($status !== 1 && $status !== 2) {
            return $this->_json(false, 'Status tidak valid');
        }

        $ok = $this->pem_pengayakan_model->update_produksi($uuid, $status, $nama);

        return $ok
        ? $this->_json(true, 'Status Produksi berhasil disimpan')
        : $this->_json(false, 'Gagal menyimpan verifikasi Produksi');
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

        $jumlah = $this->pem_pengayakan_model->update_produksi_by_tanggal($tanggal, $status, $nama);

        return $jumlah > 0
        ? $this->_json(true, $jumlah . ' Data berhasil diketahui Produksi pada tanggal ' . $tanggal)
        : $this->_json(false, 'Semua data sudah diketahui Produksi untuk tanggal ' . $tanggal);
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

        $ok = $this->pem_pengayakan_model->update_spv($uuid, $status, $nama);

        return $ok
        ? $this->_json(true, 'Status persetujuan Supervisor berhasil disimpan')
        : $this->_json(false, 'Gagal menyimpan persetujuan Supervisor');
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

        $jumlah = $this->pem_pengayakan_model->update_spv_by_tanggal($tanggal, $status, $nama);

        return $jumlah > 0
        ? $this->_json(true, $jumlah . ' Data berhasil disetujui Supervisor pada tanggal ' . $tanggal)
        : $this->_json(false, 'Semua data sudah disetujui Supervisor untuk tanggal ' . $tanggal);
    }

    /* =====================================================
     * BAGIAN 7 : CETAK EXCEL
     * ===================================================== */

    public function print_multiple_excel()
    {
        // Langkah 1: ambil data berdasarkan uuid yang dicentang
        $selected_uuids = explode(',', (string) $this->input->get('uuids'));
        $allData = array();
        foreach ($selected_uuids as $uuid) {
            $row = $this->pem_pengayakan_model->get_by_uuid($uuid);
            if (!empty($row)) {
                $allData[] = $row;
            }
        }

        if (empty($allData)) {
            $this->session->set_flashdata('error_msg', 'Data yang dipilih tidak ditemukan');
            redirect('pem_pengayakan');
        }

        // Langkah 2: urutkan dari yang paling lama
        usort($allData, function ($a, $b) {
            return strtotime($a->created_at) - strtotime($b->created_at);
        });

        // Langkah 3: buka template Excel
        $spreadsheet = IOFactory::load(FCPATH . 'assets/excel/Pemeriksaan Pengayakan.xlsx');
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'PT Charoen Pokphand Indonesia');

               // Langkah 4: isi baris data (mulai baris 10)
        $catatanArray = array();
        $row = 10;

        foreach ($allData as $data) {
            $sheet->setCellValue('A' . $row, $data->tanggal ?? '');
            $sheet->setCellValue('B' . $row, $data->shift ?? '');
            $sheet->setCellValue('C' . $row, $data->nama_barang ?? '');
            $sheet->setCellValue('D' . $row, $data->kode_produksi ?? '');
            $sheet->setCellValue('E' . $row, $data->exp_date ?? '');
            $sheet->setCellValue('F' . $row, $data->jumlah_barang ?? '');
            $sheet->setCellValue('G' . $row, $data->screen_mess ?? '');
            $sheet->setCellValue('H' . $row, $data->kerikil ?? '');
            $sheet->setCellValue('I' . $row, $data->benang ?? '');
            $sheet->setCellValue('J' . $row, '✔'); // paraf QC (pembuat data)
            // Paraf produksi hanya terisi jika sudah diketahui Produksi
            $sheet->setCellValue('K' . $row, ((int) $data->status_produksi === 1) ? '✔' : '');
            $sheet->setCellValue('L' . $row, $data->kondisi_screen_ayakan ?? '');

            if (!empty($data->catatan)) {
                $catatanArray[] = $data->catatan;
            }

            $row++;
        }

        // Langkah 5: isi catatan
        $sheet->setCellValue('B58', implode(', ', $catatanArray));

        // Langkah 6: nama & QR Supervisor dari data terakhir (QR dibuat di memori, tidak disimpan)
        $last = end($allData);

        if ((int) $last->status_spv === 1 && !empty($last->supervisor)) {
            $sheet->setCellValue('L68', $last->supervisor);

            $qr = $this->qr_image("Diverifikasi secara digital oleh Supervisor {$last->supervisor} di tanggal {$last->tgl_spv}");
            $qr->setCoordinates('L64');
            $qr->setWorksheet($sheet);
        }

        // Langkah 7: kirim file ke browser
        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="Pemeriksaan_Pengayakan_Multiple_Report.xlsx"');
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