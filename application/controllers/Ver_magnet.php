<?php
defined('BASEPATH') or exit('No direct script access allowed');
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\MemoryDrawing;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelHigh;

class Ver_magnet extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('ver_magnet_model');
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
            return $this->datatable_ssr->run($this->ver_magnet_model, 'format_datatable_row');
        }

        $data = array('active_nav' => 'ver_magnet');
        $this->load->view('partials/head', $data);
        $this->load->view('ver_magnet/ver_magnet', $data);
        $this->load->view('partials/footer');
    }

    /* =====================================================
     * BAGIAN 2 : TAMBAH DATA
     * ===================================================== */

    public function tambah()
    {
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $username = $this->session->userdata('nama');
            $insert   = $this->ver_magnet_model->insert($username);

            if ($insert) {
                $this->session->set_flashdata('success_msg', 'Data Verifikasi Magnet Trap berhasil disimpan');
            } else {
                $this->session->set_flashdata('error_msg', 'Gagal menyimpan data Verifikasi Magnet Trap');
            }
            redirect('ver_magnet');
        }

        $data = array(
            'ver_magnet' => $this->ver_magnet_model->get_all(),
            'active_nav'     => 'ver_magnet',
        );
        $this->load->view('partials/head', $data);
        $this->load->view('ver_magnet/create', $data);
        $this->load->view('partials/footer');
    }


    /* =====================================================
     * BAGIAN 3 : EDIT & UPDATE DATA
     * ===================================================== */
    // Tampilkan form edit
    public function edit($uuid)
    {
        $row = $this->ver_magnet_model->get_by_uuid($uuid);
        if (!$row) {
            show_404();
        }
        $izin = ((int) $row->is_audit === 1) ? 'can access audit page' : 'can access edit button';
        if (!can_access($izin)) {
            show_error('Akses ditolak!!!', 403);
        }

        $data['data'] = $row;
        $this->load->view('partials/head', $data);
        $this->load->view('ver_magnet/edit', $data);
        $this->load->view('partials/footer');
    }

    public function update()
    {
        if ($this->input->server('REQUEST_METHOD') !== 'POST') {
            redirect('ver_magnet');
        }

        $uuid = $this->input->post('uuid');
        $row  = $this->ver_magnet_model->get_by_uuid($uuid);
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
        ? $this->ver_magnet_model->update_audit($uuid)
        : $this->ver_magnet_model->update($uuid, $username);

        if ($ok) {
            $this->session->set_flashdata('success_msg', $is_audit
                ? 'Data Audit Verifikasi Magnet Trap berhasil di Update'
                : 'Data Verifikasi Magnet Trap berhasil diupdate');
            redirect($is_audit ? 'ver_magnet/audit' : 'ver_magnet');
        }

        $this->session->set_flashdata('error_msg', $is_audit
            ? 'Data Audit Verifikasi Magnet Trap gagal di Update'
            : 'Gagal update data Verifikasi Magnet Trap');
        redirect('ver_magnet/edit/' . $uuid);
    }

        // Halaman audit
    public function audit()
    {
        $this->ver_magnet_model->set_audit_mode(true);  

        if ($this->input->method() === 'post') {
            return $this->datatable_ssr->run($this->ver_magnet_model, 'format_audit_datatable_row');
        }

        $data = array('active_nav' => 'ver_magnet');
        $this->load->view('partials/head', $data);
        $this->load->view('ver_magnet/audit', $data);
        $this->load->view('partials/footer');
    }

// Dipanggil saat tombol edit di halaman audit diklik pada data yang belum punya salinan
    public function copy_to_audit($uuid)
    {
        $clone = $this->ver_magnet_model->copy_to_audit($uuid);
        if (!$clone) {
         $this->session->set_flashdata('error_msg', 'Gagal membuat salinan data audit.');
         redirect('ver_magnet/audit');
     }
     redirect('ver_magnet/edit/' . $clone->uuid);
 }
    /* =====================================================
     * BAGIAN 4 : HAPUS (SAMPAH) & PULIHKAN
     * ===================================================== */

    public function hapus($uuid)
    {
        if ($this->ver_magnet_model->delete($uuid)) {
            $this->session->set_flashdata('success_msg', 'Data berhasil dipindah ke sampah');
        } else {
            $this->session->set_flashdata('error_msg', 'Gagal menghapus data');
        }
        redirect('ver_magnet');
    }

    public function trash()
    {
        // harus dipanggil SEBELUM datatable_ssr->run()
        $this->ver_magnet_model->set_trash_mode(true);

        if ($this->input->method() === 'post') {
            return $this->datatable_ssr->run($this->ver_magnet_model, 'format_trash_row');
        }

        $data = array('active_nav' => 'ver_magnet');
        $this->load->view('partials/head', $data);
        $this->load->view('ver_magnet/trash', $data);
        $this->load->view('partials/footer');
    }

    public function restore($uuid)
    {
        if ($this->ver_magnet_model->restore($uuid)) {
            $this->session->set_flashdata('success_msg', 'Data berhasil dipulihkan');
        } else {
            $this->session->set_flashdata('error_msg', 'Gagal memulihkan data');
        }
        redirect('ver_magnet/trash');
    }

    /* =====================================================
     * BAGIAN 5 : RINGKASAN & HITUNG DATA BELUM
     * ===================================================== */

    public function summary()
    {
        $s = $this->ver_magnet_model->get_summary($this->input->get('tanggal'));
        $this->output->set_content_type('application/json')->set_output(json_encode($s));
    }

    // Dipakai pop up "Diketahui Semua"
    public function count_belum()
    {
        $tanggal = (string) $this->input->get('tanggal');
        $jenis   = ($this->input->get('jenis') === 'spv') ? 'spv' : 'produksi';

        $this->output->set_content_type('application/json')->set_output(json_encode(array(
            'jumlah' => (int) $this->ver_magnet_model->count_belum($tanggal, $jenis),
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

        $ok = $this->ver_magnet_model->update_produksi($uuid, $status, $nama);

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

        $jumlah = $this->ver_magnet_model->update_produksi_by_tanggal($tanggal, $status, $nama);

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

        $ok = $this->ver_magnet_model->update_spv($uuid, $status, $nama);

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

        $jumlah = $this->ver_magnet_model->update_spv_by_tanggal($tanggal, $status, $nama);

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
            $row = $this->ver_magnet_model->get_by_uuid($uuid);
            if (!empty($row)) {
                $allData[] = $row;
            }
        }

        if (empty($allData)) {
            $this->session->set_flashdata('error_msg', 'Data yang dipilih tidak ditemukan');
            redirect('ver_magnet');
        }

        // Langkah 2: urutkan dari yang paling lama
        usort($allData, function ($a, $b) {
            return strtotime($a->created_at) - strtotime($b->created_at);
        });

        // Langkah 3: buka template Excel
        $spreadsheet = IOFactory::load(FCPATH . 'assets/excel/Verifikasi Magnet Trap.xlsx');
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'PT Charoen Pokphand Indonesia');

        // Langkah 4: isi baris data (mulai baris 10)
        $catatanArray = array();
        $row = 10;

        foreach ($allData as $data) {
            $diketahui = ((int) $data->status_produksi === 1);

            $sheet->setCellValue('A' . $row, !empty($data->tanggal) ? date('d-m-Y', strtotime($data->tanggal)) : '');
            $sheet->setCellValue('B' . $row, $data->shift ?? '');
            $sheet->setCellValue('C' . $row, ($data->nama_produk ?? '') . ' / ' . ($data->kode_produksi ?? ''));
            // Nama & paraf Produksi hanya terisi jika sudah diketahui Produksi
            $sheet->setCellValue('D' . $row, $diketahui ? ($data->produksi ?? '') : '');
            $sheet->setCellValue('E' . $row, $data->jumlah_temuan ?? '');
            $sheet->setCellValue('F' . $row, $data->keterangan ?? '');
            $sheet->setCellValue('H' . $row, '✔'); // paraf QC (pembuat data)
            $sheet->setCellValue('I' . $row, $diketahui ? '✔' : '');

            if (!empty($data->catatan)) {
                $catatanArray[] = $data->catatan;
            }

            $row++;
        }

        // Langkah 5: catatan
        $sheet->setCellValue('B60', implode(', ', $catatanArray));

        // Langkah 6: supervisor & QR (dari data terakhir, hanya jika sudah disetujui SPV)
        $last = end($allData);
        if ((int) $last->status_spv === 1) {
            if (!empty($last->supervisor)) {
                $sheet->setCellValue('H70', $last->supervisor);
            }
            $qr = $this->qr_image("Disahkan secara digital oleh Supervisor {$last->supervisor} di tanggal {$last->tgl_spv}");
            $qr->setCoordinates('H65');
            $qr->setWorksheet($sheet);
        }

        // Langkah 7: kirim file ke browser
        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="Verifikasi_Magnet_Trap_Multiple_Report.xlsx"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
    }

    // Membuat gambar QR dari teks (di memori, tidak disimpan)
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