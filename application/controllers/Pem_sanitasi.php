<?php
defined('BASEPATH') or exit('No direct script access allowed');
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\MemoryDrawing;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelHigh;

class Pem_sanitasi extends CI_Controller
{
    const BATAS_AWAL  = 2097152;   // ukuran dasar maksimal: 2 MB
    const SISA_PERSEN = 0.3;       // hasil akhir = 30% dari ukuran dasar

    public function __construct()
    {
        parent::__construct();
        $this->load->model('pem_sanitasi_model');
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
            return $this->datatable_ssr->run($this->pem_sanitasi_model, 'format_datatable_row');
        }

        $data = array('active_nav' => 'pem_sanitasi');
        $this->load->view('partials/head', $data);
        $this->load->view('pem_sanitasi/pem_sanitasi', $data);
        $this->load->view('partials/footer');
    }

    /* =====================================================
     * BAGIAN 2 : TAMBAH DATA
     * ===================================================== */

    public function tambah()
    {
        // Jika form dikirim (POST) -> simpan data
        if ($this->input->server('REQUEST_METHOD') === 'POST') {

            // Langkah 1: siapkan folder upload
            if (!is_dir('./assets/uploads/pem_sanitasi/')) {
                mkdir('./assets/uploads/pem_sanitasi/', 0777, true);
            }

            // Langkah 2: upload foto hand basin (jika ada)
            $hand_basin_path = null;

            $config['upload_path']   = './assets/uploads/pem_sanitasi/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['max_size']      = 3072;
            $this->load->library('upload', $config);

            if (!empty($_FILES['hand_basin']['name'])) {
                if ($this->upload->do_upload('hand_basin')) {
                 $nama            = $this->_kompres_gambar($this->upload->data('file_name'));
                 $hand_basin_path = 'assets/uploads/pem_sanitasi/' . $nama;
             } else {
                $this->session->set_flashdata('error_msg', $this->upload->display_errors());
                redirect('pem_sanitasi/tambah');
            }
        }

            // Langkah 3: simpan ke database (input form diambil di model)
        $username = $this->session->userdata('nama');
        $insert   = $this->pem_sanitasi_model->insert($username, $hand_basin_path);

            // Langkah 4: pesan hasil
        if ($insert) {
            $this->session->set_flashdata('success_msg', 'Data Pemeriksaan Sanitasi berhasil disimpan');
        } else {
            $this->session->set_flashdata('error_msg', 'Gagal menyimpan data Pemeriksaan Sanitasi');
        }
        redirect('pem_sanitasi');
    }

        // Jika bukan POST -> tampilkan form tambah
    $data = array('active_nav' => 'pem_sanitasi');
    $this->load->view('partials/head', $data);
    $this->load->view('pem_sanitasi/create', $data);
    $this->load->view('partials/footer');
}

    /* =====================================================
     * BAGIAN 3 : EDIT & UPDATE DATA
     * ===================================================== */

    public function edit($uuid)
    {
        $row = $this->pem_sanitasi_model->get_by_uuid($uuid);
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
            $map = ['✔' => 'Sesuai', '✘' => 'Tidak Sesuai'];

            foreach ($this->Master_audit_model->get_active_by_form('pem_sanitasi') as $rule) {
                if ($rule->field_name !== 'std_handbasin') {
                    continue;
                }

                $sekarang = $map[$row->std_handbasin] ?? $row->std_handbasin;

                if ($sekarang !== $rule->standard_value) {
                    $audit_diubah['std_handbasin'] = ['dari' => $sekarang, 'ke' => $rule->standard_value];
                    $row->std_handbasin = $rule->standard_value;
                }
            }
        }

        $data['data']         = $row;
        $data['audit_diubah'] = $audit_diubah;
        $this->load->view('partials/head', $data);
        $this->load->view('pem_sanitasi/edit', $data);
        $this->load->view('partials/footer');
    }

    public function update()
    {
        if ($this->input->server('REQUEST_METHOD') !== 'POST') {
            redirect('pem_sanitasi');
        }

        $uuid           = $this->input->post('uuid');
        $old_hand_basin = $this->input->post('old_hand_basin');

        $row = $this->pem_sanitasi_model->get_by_uuid($uuid);
        if (!$row) {
            show_404();
        }
        $is_audit = ((int) $row->is_audit === 1);
        $izin = $is_audit ? 'can access audit page' : 'can access edit button';
        if (!can_access($izin)) {
            show_error('Akses ditolak!!!', 403);
        }

        $hand_basin_path = $old_hand_basin;

        if (!empty($_FILES['hand_basin']['name'])) {
            $config['upload_path']   = './assets/uploads/pem_sanitasi/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['max_size']      = 3072;
            $config['file_name']     = time() . '_handbasin';
            $this->load->library('upload', $config);

            if ($this->upload->do_upload('hand_basin')) {
                $nama            = $this->_kompres_gambar($this->upload->data('file_name'));
                $hand_basin_path = 'assets/uploads/pem_sanitasi/' . $nama;

            // hapus foto lama HANYA jika tidak dipakai baris lain (data real / salinan audit)
                $dipakai = $this->db->where('hand_basin', $old_hand_basin)->count_all_results('pem_sanitasi');
                if ($dipakai === 1 && !empty($old_hand_basin) && is_file(FCPATH . $old_hand_basin)) {
                    unlink(FCPATH . $old_hand_basin);
                }
            } else {
                $this->session->set_flashdata('error_msg', $this->upload->display_errors());
                redirect('pem_sanitasi/edit/' . $uuid);
            }
        }
        
        $username = $this->session->userdata('nama');
        $ok = $is_audit
        ? $this->pem_sanitasi_model->update_audit($uuid, $hand_basin_path)
        : $this->pem_sanitasi_model->update($uuid, $username, $hand_basin_path);

        if ($ok) {
            $this->session->set_flashdata('success_msg', $is_audit
                ? 'Data Audit Pemeriksaan Sanitasi berhasil di Update'
                : 'Data Pemeriksaan Sanitasi berhasil diupdate');
            redirect($is_audit ? 'pem_sanitasi/audit' : 'pem_sanitasi');
        }

        $this->session->set_flashdata('error_msg', $is_audit
            ? 'Data Audit Pemeriksaan Sanitasi gagal di Update'
            : 'Gagal update data Pemeriksaan Sanitasi');
        redirect('pem_sanitasi/edit/' . $uuid);
    }

    // Halaman audit
    public function audit()
    {
        $this->pem_sanitasi_model->set_audit_mode(true);  

        if ($this->input->method() === 'post') {
            return $this->datatable_ssr->run($this->pem_sanitasi_model, 'format_audit_datatable_row');
        }

        $data = array('active_nav' => 'pem_sanitasi');
        $this->load->view('partials/head', $data);
        $this->load->view('pem_sanitasi/audit', $data);
        $this->load->view('partials/footer');
    }

// Dipanggil saat tombol edit di halaman audit diklik pada data yang belum punya salinan
    public function copy_to_audit($uuid)
    {
        $clone = $this->pem_sanitasi_model->copy_to_audit($uuid);
        if (!$clone) {
         $this->session->set_flashdata('error_msg', 'Gagal membuat salinan data audit.');
         redirect('pem_sanitasi/audit');
     }
     redirect('pem_sanitasi/edit/' . $clone->uuid);
 }

 private function _kompres_gambar($file_name)
 {
    $path   = FCPATH . 'assets/uploads/pem_sanitasi/' . $file_name;
    $target = (int) (min(filesize($path), self::BATAS_AWAL) * self::SISA_PERSEN);

    @ini_set('memory_limit', '512M');

    $info = getimagesize($path);
    if (!$info) {
        return $file_name;
    }
    $src = ($info[2] === IMAGETYPE_PNG) ? imagecreatefrompng($path) : imagecreatefromjpeg($path);
    if (!$src) {
        return $file_name;
    }

    // Foto HP: perbaiki rotasi dari EXIF
    if ($info[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
        $exif = @exif_read_data($path);
        $deg  = array(3 => 180, 6 => -90, 8 => 90);
        if (!empty($exif['Orientation']) && isset($deg[$exif['Orientation']])) {
            $src = imagerotate($src, $deg[$exif['Orientation']], 0);
        }
    }

    // Kanvas putih (supaya PNG transparan tidak jadi hitam)
    $img = imagecreatetruecolor(imagesx($src), imagesy($src));
    imagefill($img, 0, 0, imagecolorallocate($img, 255, 255, 255));
    imagecopy($img, $src, 0, 0, 0, 0, imagesx($src), imagesy($src));
    imagedestroy($src);

    $baru   = pathinfo($file_name, PATHINFO_FILENAME) . '.jpg';
    $tujuan = FCPATH . 'assets/uploads/pem_sanitasi/' . $baru;
    $q      = 85;

    while (true) {
        imagejpeg($img, $tujuan, $q);
        clearstatcache(true, $tujuan);
        if (filesize($tujuan) <= $target) {
            break;
        }
        if ($q > 50) {
            $q -= 10;
        } else {
            if (imagesx($img) < 800) {
                break;
            }
            $img = imagescale($img, (int) (imagesx($img) * 0.8));
        }
    }
    imagedestroy($img);

    if ($baru !== $file_name) {
        @unlink($path); 
    }
    return $baru;
}
    /* =====================================================
     * BAGIAN 4 : HAPUS (SAMPAH) & PULIHKAN
     * ===================================================== */

    public function hapus($uuid)
    {
        $ok = $this->pem_sanitasi_model->delete($uuid);

        if ($ok) {
            $this->session->set_flashdata('success_msg', 'Data berhasil dipindah ke sampah');
        } else {
            $this->session->set_flashdata('error_msg', 'Gagal menghapus data');
        }
        redirect('pem_sanitasi');
    }

    public function trash()
    {
    // harus dipanggil SEBELUM datatable_ssr->run()
        $this->pem_sanitasi_model->set_trash_mode(true);

        if ($this->input->method() === 'post') {
            return $this->datatable_ssr->run($this->pem_sanitasi_model, 'format_trash_row');
        }

        $data = array('active_nav' => 'pem_sanitasi');
        $this->load->view('partials/head', $data);
        $this->load->view('pem_sanitasi/trash', $data);
        $this->load->view('partials/footer');
    }

    public function restore($uuid)
    {
        $ok = $this->pem_sanitasi_model->restore($uuid);

        if ($ok) {
            $this->session->set_flashdata('success_msg', 'Data berhasil dipulihkan');
        } else {
            $this->session->set_flashdata('error_msg', 'Gagal memulihkan data');
        }
        redirect('pem_sanitasi/trash');
    }

// Ringkasan jumlah data (dipanggil setelah tabel digambar)
    public function summary()
    {
        $s = $this->pem_sanitasi_model->get_summary($this->input->get('tanggal'));
        $this->output->set_content_type('application/json')->set_output(json_encode($s));
    }

// Dipakai pop up "Setujui Semua" / "Diketahui Semua"
    public function count_belum()
    {
        $jenis   = $this->input->get('jenis') === 'SPV' ? 'SPV' : 'Produksi';
        $tanggal = (string) $this->input->get('tanggal');

        $this->output->set_content_type('application/json')->set_output(json_encode(array(
            'jumlah' => (int) $this->pem_sanitasi_model->count_belum($jenis, $tanggal),
        )));
    }

    /* =====================================================
     * BAGIAN 6 : VERIFIKASI BANYAK DATA (MULTI) PER TANGGAL
     * Tanggal diambil dari filter tanggal di halaman index.
     * Hanya data yang masih "Belum" yang diproses.
     * ===================================================== */

// Balasan JSON untuk request AJAX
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

        $ok = $this->pem_sanitasi_model->update_spv($uuid, $status, $nama);

        return $ok
        ? $this->_json(true, 'Status Supervisor berhasil disimpan')
        : $this->_json(false, 'Gagal menyimpan verifikasi SPV');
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

        $ok = $this->pem_sanitasi_model->update_produksi($uuid, $status, $nama);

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

        $jumlah = $this->pem_sanitasi_model->update_spv_by_tanggal($tanggal, $status, $nama);

        return $jumlah > 0
        ? $this->_json(true, $jumlah . ' Data berhasil disetujui Supervisor pada tanggal ' . $tanggal)
        : $this->_json(false, 'Semua data sudah disetujui Supervisor untuk tanggal ' . $tanggal);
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

        $jumlah = $this->pem_sanitasi_model->update_produksi_by_tanggal($tanggal, $status, $nama);

        return $jumlah > 0
        ? $this->_json(true, $jumlah . ' data berhasil diketahui Produksi pada tanggal ' . $tanggal)
        : $this->_json(false, 'Semua data sudah diketahui Produksi untuk tanggal ' . $tanggal);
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
            $row = $this->pem_sanitasi_model->get_by_uuid($uuid);
            if (!empty($row)) {
                $allData[] = $row;
            }
        }

        if (empty($allData)) {
            $this->session->set_flashdata('error_msg', 'Data yang dipilih tidak ditemukan');
            redirect('pem_sanitasi');
        }

        // Langkah 2: urutkan dari yang paling lama
        usort($allData, function ($a, $b) {
            return strtotime($a->created_at) - strtotime($b->created_at);
        });

        // Langkah 3: buka template Excel
        $spreadsheet = IOFactory::load(FCPATH . 'assets/excel/Pemeriksaan Sanitasi.xlsx');
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'PT Charoen Pokphand Indonesia');

        // Langkah 4: isi baris data (mulai baris 11)
        $shiftArray   = array();
        $catatanArray = array();
        $row = 11;

        foreach ($allData as $data) {
            if (!empty($data->tanggal)) {
                $sheet->setCellValue('A6', 'Hari / Tanggal : ' . date('l, d-m-Y', strtotime($data->tanggal)));
            }

            if (!empty($data->shift) && !in_array($data->shift, $shiftArray)) {
                $shiftArray[] = $data->shift;
            }

            $sheet->setCellValue('A' . $row, $data->pukul ?? '');
            $sheet->setCellValue('B' . $row, $data->std_handbasin ?? '');

            // foto hand basin
            if (!empty($data->hand_basin) && is_file(FCPATH . $data->hand_basin)) {
                $drawing = new Drawing();
                $drawing->setPath(FCPATH . $data->hand_basin);
                $drawing->setCoordinates('C' . $row);
                $drawing->setWidth(100);
                $drawing->setHeight(100);
                $drawing->setWorksheet($sheet);
            }

            $sheet->setCellValue('D' . $row, $data->keterangan ?? '');
            $sheet->setCellValue('E' . $row, '✔'); // paraf QC (pembuat data)
            $sheet->setCellValue('F' . $row, ((int) $data->status_produksi === 1) ? '✔' : '');

            if (!empty($data->catatan)) {
                $catatanArray[] = $data->catatan;
            }

            $row++;
        }

        // Langkah 5: isi shift & catatan
        $sheet->setCellValue('D6', 'Shift : ' . implode(', ', $shiftArray));
        $sheet->setCellValue('A25', implode(', ', $catatanArray));

        // Langkah 6: QR code dari data terakhir (dibuat di memori, tidak disimpan)
        $last = end($allData);
        if (!empty($last->nama)) {
            $sheet->setCellValue('A35', $last->nama);
        }
        if ((int) $last->status_spv === 1 && !empty($last->supervisor)) {
            $sheet->setCellValue('E35', $last->supervisor);
        }

        if (!empty($last->nama)) {
            $qr = $this->qr_image("Diperiksa secara digital oleh QC Inspector {$last->nama} di tanggal {$last->created_at}");
            $qr->setCoordinates('A31');
            $qr->setWorksheet($sheet);
        }

        if ((int) $last->status_spv === 1) {
            $qr = $this->qr_image("Diverifikasi secara digital oleh Supervisor {$last->supervisor} di tanggal {$last->tgl_spv}");
            $qr->setCoordinates('E31');
            $qr->setWorksheet($sheet);
        }

        // Langkah 7: kirim file ke browser
        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="Pemeriksaan_Sanitasi_Multiple_Report.xlsx"');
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