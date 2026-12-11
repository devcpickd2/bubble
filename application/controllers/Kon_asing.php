<?php
defined('BASEPATH') or exit('No direct script access allowed');
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\MemoryDrawing;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelHigh;

class Kon_asing extends CI_Controller
{
    const MAX_BARIS_EXCEL = 11;           
    const MAX_UPLOAD_KB   = 3072;      
    const BATAS_AWAL      = 2097152;   
    const SISA_PERSEN     = 0.3;      

    public function __construct()
    {
        parent::__construct();
        $this->load->model('kon_asing_model'); 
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
            return $this->datatable_ssr->run($this->kon_asing_model, 'format_datatable_row');
        }

        $data = array('active_nav' => 'kon_asing');
        $this->load->view('partials/head', $data);
        $this->load->view('kon_asing/kon_asing', $data);
        $this->load->view('partials/footer');
    }

    /* =====================================================
     * BAGIAN 2 : TAMBAH DATA
     * ===================================================== */

    public function tambah()
    {
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $error = null;
            $bukti = $this->_upload_bukti($error);

            if ($bukti === false) {
                $this->session->set_flashdata('error_msg', 'Gagal upload bukti: ' . $error);
                redirect('kon_asing/tambah');
            }

            $username = $this->session->userdata('nama');
            $insert   = $this->kon_asing_model->insert($username, $bukti);

            if ($insert) {
                $this->session->set_flashdata('success_msg', 'Data Kontaminasi Benda Asing berhasil disimpan');
            } else {
                $this->_hapus_file($bukti); // batalkan file yang sudah terlanjur diupload
                $this->session->set_flashdata('error_msg', 'Gagal menyimpan data Kontaminasi Benda Asing');
            }
            redirect('kon_asing');
        }

        $data = array('active_nav' => 'kon_asing');
        $this->load->view('partials/head', $data);
        $this->load->view('kon_asing/create', $data);
        $this->load->view('partials/footer');
    }

    /* =====================================================
     * BAGIAN 3 : EDIT & UPDATE DATA
     * ===================================================== */
    // Tampilkan form edit
    public function edit($uuid)
    {
        $row = $this->kon_asing_model->get_by_uuid($uuid);
        $this->_guard_edit($row);
        if (!$row) {
            show_404();
        }
        $izin = ((int) $row->is_audit === 1) ? 'can access audit page' : 'can access edit button';
        if (!can_access($izin)) {
            show_error('Akses ditolak!!!', 403);
        }

        $data = array('data' => $row, 'active_nav' => 'kon_asing');
        $this->load->view('partials/head', $data);
        $this->load->view('kon_asing/edit', $data);
        $this->load->view('partials/footer');
    }

    public function update()
    {
    // Hanya boleh lewat POST
        if ($this->input->server('REQUEST_METHOD') !== 'POST') {
            redirect('kon_asing');
        }

        $uuid = $this->input->post('uuid');
        if (!$uuid) {
            $this->session->set_flashdata('error_msg', 'UUID tidak ditemukan');
            redirect('kon_asing');
        }

        $lama = $this->kon_asing_model->get_by_uuid($uuid);
        if (!$lama) {
            show_404();
        }

        $is_audit = ((int) $lama->is_audit === 1);
        if ($is_audit) {
            if (!can_access('can access audit page')) {
                show_error('Akses ditolak!!!', 403);
            }
        } else {
            $this->_guard_edit($lama);
        }

        $error = null;
        $bukti = $this->_upload_bukti($error);
        if ($bukti === false) {
            $this->session->set_flashdata('error_msg', 'Gagal upload bukti: ' . $error);
            redirect('kon_asing/edit/' . $uuid);
        }

        $username = $this->session->userdata('nama');
        $ok = $is_audit
        ? $this->kon_asing_model->update_audit($uuid, $bukti)
        : $this->kon_asing_model->update($uuid, $username, $bukti);

        if ($ok) {
        // Hapus file lama hanya jika tidak dipakai baris lain (data real / salinan audit)
            if ($bukti !== null && !empty($lama->bukti)) {
                $dipakai = $this->db->where('bukti', $lama->bukti)->count_all_results('kon_asing');
                if ($dipakai === 0) {
                    $this->_hapus_file($lama->bukti);
                }
            }

            $this->session->set_flashdata('success_msg', $is_audit
                ? 'Data Audit Kontaminasi Benda Asing berhasil di Update'
                : 'Data Kontaminasi Benda Asing berhasil diupdate');
            redirect($is_audit ? 'kon_asing/audit' : 'kon_asing');
        }

        $this->_hapus_file($bukti);
        $this->session->set_flashdata('error_msg', $is_audit
            ? 'Data Audit Kontaminasi Benda Asing gagal di Update'
            : 'Gagal update data Kontaminasi Benda Asing');
        redirect('kon_asing/edit/' . $uuid);
    }

    // Data harus ada dan belum disetujui SPV
    private function _guard_edit($row)
    {
        if (empty($row)) {
            $this->session->set_flashdata('error_msg', 'Data tidak ditemukan');
            redirect('kon_asing');
        }
        if ((int) $row->status_spv === 1) {
            $this->session->set_flashdata('error_msg', 'Data yang sudah disetujui Supervisor tidak dapat diedit');
            redirect('kon_asing');
        }
    }

    /* ---------- UPLOAD BUKTI ----------
     * Return: null  = tidak ada file diupload
     *         false = upload gagal ($error berisi alasan)
     *         string = nama file hasil upload
     */
    private function _upload_bukti(&$error = null)
    {
        if (empty($_FILES['bukti']['name'])) {
            return null;
        }

        $dir = FCPATH . 'uploads/bukti/';
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $this->load->library('upload');
        $this->upload->initialize(array(
            'upload_path'   => $dir,
            'allowed_types' => 'jpg|jpeg|png',
            'max_size'      => self::MAX_UPLOAD_KB,
            'encrypt_name'  => true,
        ));

        if (!$this->upload->do_upload('bukti')) {
            $error = strip_tags($this->upload->display_errors('', ''));
            return false;
        }
        return $this->_kompres_gambar($this->upload->data('file_name'));
    }

    private function _kompres_gambar($file_name)
    {
        $path   = FCPATH . 'uploads/bukti/' . $file_name;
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
        $tujuan = FCPATH . 'uploads/bukti/' . $baru;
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

    private function _hapus_file($nama_file)
    {
        if (empty($nama_file)) {
            return;
        }
        $path = FCPATH . 'uploads/bukti/' . basename($nama_file);
        if (is_file($path)) {
            @unlink($path);
        }
    }

    // Halaman audit
    public function audit()
    {
        $this->kon_asing_model->set_audit_mode(true);  

        if ($this->input->method() === 'post') {
            return $this->datatable_ssr->run($this->kon_asing_model, 'format_audit_datatable_row');
        }

        $data = array('active_nav' => 'kon_asing');
        $this->load->view('partials/head', $data);
        $this->load->view('kon_asing/audit', $data);
        $this->load->view('partials/footer');
    }

    // Dipanggil saat tombol edit di halaman audit diklik pada data yang belum punya salinan
    public function copy_to_audit($uuid)
    {
        $clone = $this->kon_asing_model->copy_to_audit($uuid);
        if (!$clone) {
           $this->session->set_flashdata('error_msg', 'Gagal membuat salinan data audit.');
           redirect('kon_asing/audit');
       }
       redirect('kon_asing/edit/' . $clone->uuid);
   }

    /* =====================================================
     * BAGIAN 4 : HAPUS (SAMPAH) & PULIHKAN
     * File bukti TIDAK dihapus agar data bisa dipulihkan.
     * ===================================================== */

    public function hapus($uuid)
    {
        if ($this->kon_asing_model->delete($uuid)) {
            $this->session->set_flashdata('success_msg', 'Data berhasil dipindah ke sampah');
        } else {
            $this->session->set_flashdata('error_msg', 'Gagal menghapus data');
        }
        redirect('kon_asing');
    }

    public function trash()
    {
        // harus dipanggil SEBELUM datatable_ssr->run()
        $this->kon_asing_model->set_trash_mode(true);

        if ($this->input->method() === 'post') {
            return $this->datatable_ssr->run($this->kon_asing_model, 'format_trash_row');
        }

        $data = array('active_nav' => 'kon_asing');
        $this->load->view('partials/head', $data);
        $this->load->view('kon_asing/trash', $data);
        $this->load->view('partials/footer');
    }

    public function restore($uuid)
    {
        if ($this->kon_asing_model->restore($uuid)) {
            $this->session->set_flashdata('success_msg', 'Data berhasil dipulihkan');
        } else {
            $this->session->set_flashdata('error_msg', 'Gagal memulihkan data');
        }
        redirect('kon_asing/trash');
    }

    /* =====================================================
     * BAGIAN 5 : RINGKASAN & HITUNG DATA BELUM
     * ===================================================== */

    public function summary()
    {
        $s = $this->kon_asing_model->get_summary($this->input->get('tanggal'));
        $this->output->set_content_type('application/json')->set_output(json_encode($s));
    }

    // Dipakai pop up "Setujui Semua" / "Diketahui Semua"
    public function count_belum()
    {
        $jenis   = $this->input->get('jenis') === 'SPV' ? 'SPV' : 'Produksi';
        $tanggal = (string) $this->input->get('tanggal');

        $this->output->set_content_type('application/json')->set_output(json_encode(array(
            'jumlah' => (int) $this->kon_asing_model->count_belum($jenis, $tanggal),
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

        $ok = $this->kon_asing_model->update_spv($uuid, $status, $nama);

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

        $ok = $this->kon_asing_model->update_produksi($uuid, $status, $nama);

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

        $jumlah = $this->kon_asing_model->update_spv_by_tanggal($tanggal, $status, $nama);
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

        $jumlah = $this->kon_asing_model->update_produksi_by_tanggal($tanggal, $status, $nama);
        $kata   = ($status === 1) ? 'diketahui' : 'ditandai tidak diketahui';

        return $jumlah > 0
        ? $this->_json(true, $jumlah . ' data berhasil ' . $kata . ' Produksi pada tanggal ' . $tanggal)
        : $this->_json(false, 'Tidak ada data yang perlu diverifikasi Produksi untuk tanggal ' . $tanggal);
    }

    /* =====================================================
     * BAGIAN 7 : CETAK EXCEL (QR dibuat di memori, tidak disimpan)
     * Template: baris data 11-21 | catatan B22 | QR baris 28 | nama baris 33
     * ===================================================== */

    public function print_multiple_excel()
    {
        // Langkah 1: ambil data berdasarkan uuid yang dicentang
        $selected_uuids = array_filter(array_map('trim', explode(',', (string) $this->input->get('uuids'))));
        $allData = array();
        foreach ($selected_uuids as $uuid) {
            $row = $this->kon_asing_model->get_by_uuid($uuid);
            if (!empty($row)) {
                $allData[] = $row;
            }
        }

        if (empty($allData)) {
            $this->session->set_flashdata('error_msg', 'Data yang dipilih tidak ditemukan');
            redirect('kon_asing');
        }
        if (count($allData) > self::MAX_BARIS_EXCEL) {
            $this->session->set_flashdata('error_msg', 'Maksimal ' . self::MAX_BARIS_EXCEL . ' data per cetakan');
            redirect('kon_asing');
        }

        // Langkah 2: urutkan dari yang paling lama
        usort($allData, function ($a, $b) {
            return strtotime($a->created_at) - strtotime($b->created_at);
        });

        // Langkah 3: buka template Excel
        $spreadsheet = IOFactory::load(FCPATH . 'assets/excel/Kontaminasi Benda Asing.xlsx');
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'PT Charoen Pokphand Indonesia');

        // Langkah 4: isi baris data (mulai baris 11)
        $hari = array(
            'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 'Thursday' => 'Kamis',
            'Friday' => 'Jumat', 'Saturday' => 'Sabtu', 'Sunday' => 'Minggu',
        );
        $tglData = end($allData)->tanggal;
        if (!empty($tglData)) {
            $ts = strtotime($tglData);
            $sheet->setCellValue('A6', 'Hari / Tanggal : ' . $hari[date('l', $ts)] . ', ' . date('d m Y', $ts));
        }

        $shiftList  = array();
        $catatanAll = array();
        $startRow   = 11;

        foreach ($allData as $index => $data) {
            if (!empty($data->shift) && !in_array($data->shift, $shiftList)) {
                $shiftList[] = $data->shift;
            }
            if (!empty($data->catatan)) {
                $catatanAll[] = $data->catatan;
            }

            $row = $startRow + $index;
            $sheet->getRowDimension($row)->setRowHeight(80);

            $sheet->setCellValue('A' . $row, $data->pukul ?? '');
            $sheet->setCellValue('B' . $row, $data->jenis_kontaminan ?? '');
            $sheet->getStyle('D' . $row)->getAlignment()->setWrapText(true);
            $sheet->setCellValue('D' . $row, ($data->kode_produksi ?? '') . ' / ' . ($data->kode_produksi ?? ''));
            $sheet->setCellValue('E' . $row, $data->tahapan ?? '');
            $sheet->setCellValue('F' . $row, $data->keterangan ?? '');
            $sheet->setCellValue('G' . $row, '✔'); // paraf QC (pembuat data)
            $sheet->setCellValue('H' . $row, ((int) $data->status_produksi === 1) ? '✔' : '');

            // Bukti: gambar di kolom C
            $fileBukti = !empty($data->bukti) ? FCPATH . 'uploads/bukti/' . basename($data->bukti) : '';
            if ($fileBukti !== '' && is_file($fileBukti)) {
                $img = new Drawing();
                $img->setName('Bukti');
                $img->setDescription('Bukti');
                $img->setPath($fileBukti);
                $img->setHeight(70);
                $img->setOffsetX(5);
                $img->setOffsetY(5);
                $img->setCoordinates('C' . $row);
                $img->setWorksheet($sheet);
            } else {
                $sheet->setCellValue('C' . $row, 'Tidak ada bukti');
            }
        }

        $sheet->setCellValue('D6', 'Shift : ' . implode(', ', $shiftList));
        $sheet->setCellValue('B22', implode(', ', $catatanAll));

        // Langkah 5: nama penandatangan (hanya yang sudah disetujui)
        $last = end($allData);

        if (!empty($last->nama)) {
            $sheet->setCellValue('A33', $last->nama);
        }
        if ((int) $last->status_spv === 1 && !empty($last->supervisor)) {
            $sheet->setCellValue('G33', $last->supervisor);
        }

        // Langkah 6: QR code dari data terakhir (dibuat di memori, tidak disimpan)
        if (!empty($last->nama)) {
            $qr = $this->qr_image("Diperiksa secara digital oleh QC Inspector {$last->nama} di tanggal {$last->created_at}");
            $qr->setCoordinates('A28');
            $qr->setWorksheet($sheet);
        }

        if ((int) $last->status_spv === 1) {
            $qr = $this->qr_image("Diverifikasi secara digital oleh Supervisor {$last->supervisor} di tanggal {$last->tgl_spv}");
            $qr->setCoordinates('G28');
            $qr->setWorksheet($sheet);
        }

        // Langkah 7: kirim file ke browser
        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="kon_asing_Multiple_Report.xlsx"');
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