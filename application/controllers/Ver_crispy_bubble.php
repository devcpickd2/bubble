<?php
defined('BASEPATH') or exit('No direct script access allowed');
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\MemoryDrawing;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelHigh;

class Ver_crispy_bubble extends CI_Controller
{

    const BATAS_AWAL  = 2097152;   // ukuran dasar maksimal: 2 MB
    const SISA_PERSEN = 0.3;       // hasil akhir = 30% dari ukuran dasar

    public function __construct()
    {
        parent::__construct();
        $this->load->model('ver_crispy_bubble_model');
        $this->load->model('master_produk_cb_model');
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
            return $this->datatable_ssr->run($this->ver_crispy_bubble_model, 'format_datatable_row');
        }

        $data = array('active_nav' => 'ver_crispy_bubble');
        $this->load->view('partials/head', $data);
        $this->load->view('ver_crispy_bubble/ver_crispy_bubble', $data);
        $this->load->view('partials/footer');
    }

    /* =====================================================
     * BAGIAN 2 : UPLOAD GAMBAR (gambar_1 .. gambar_4)
     * Mengembalikan array kolom => path untuk file yang diupload.
     * Jika ada yang gagal, mengembalikan string pesan error.
     * ===================================================== */

    private function _upload_gambar()
    {
        $hasil = array();

        if (!is_dir('./assets/uploads/')) {
            mkdir('./assets/uploads/', 0777, true);
        }

        for ($i = 1; $i <= 4; $i++) {
            $field = 'gambar_' . $i;
            if (empty($_FILES[$field]['name'])) {
                continue;
            }

            $config = array(
                'upload_path'   => './assets/uploads/',
                'allowed_types' => 'jpg|jpeg|png',
                'max_size'      => 3072, 
                'encrypt_name'  => true,
            );

            $this->load->library('upload');
            $this->upload->initialize($config);

            if ($this->upload->do_upload($field)) {
                $nama          = $this->_kompres_gambar($this->upload->data('file_name'));
                $hasil[$field] = 'assets/uploads/' . $nama;
            } else {
                return 'Gagal upload Gambar ' . $i . ': ' . strip_tags($this->upload->display_errors());
            }
        }

        return $hasil;
    }

    private function _kompres_gambar($file_name)
    {
        $path   = FCPATH . 'assets/uploads/' . $file_name;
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
        $tujuan = FCPATH . 'assets/uploads/' . $baru;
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
     * BAGIAN 3 : TAMBAH DATA
     * ===================================================== */

    public function tambah()
    {
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $gambar = $this->_upload_gambar();
            if (is_string($gambar)) {
                $this->session->set_flashdata('error_msg', $gambar);
                redirect('ver_crispy_bubble/tambah');
            }

            $username = $this->session->userdata('nama');
            $insert   = $this->ver_crispy_bubble_model->insert($username, $gambar);

            if ($insert) {
                $this->session->set_flashdata('success_msg', 'Data Verifikasi Proses Produksi berhasil disimpan');
            } else {
                $this->session->set_flashdata('error_msg', 'Gagal menyimpan data Verifikasi Proses Produksi');
            }
            redirect('ver_crispy_bubble');
        }

        $data = array(
            'produk_list'       => $this->master_produk_cb_model->for_form(),
            'active_nav'        => 'ver_crispy_bubble',
        );
        $this->load->view('partials/head', $data);
        $this->load->view('ver_crispy_bubble/create', $data);
        $this->load->view('partials/footer');
    }

    /* =====================================================
     * BAGIAN 3 : EDIT & UPDATE DATA
     * ===================================================== */
    // Tampilkan form edit
    public function edit($uuid)
    {
        $row = $this->ver_crispy_bubble_model->get_by_uuid($uuid);
        if (!$row) {
            show_404();
        }
        $izin = ((int) $row->is_audit === 1) ? 'can access audit page' : 'can access edit button';
        if (!can_access($izin)) {
            show_error('Akses ditolak!!!', 403);
        }

        $data['data'] = $row;
        $data['produk_list'] = $this->master_produk_cb_model->for_form();
        $this->load->view('partials/head', $data);
        $this->load->view('ver_crispy_bubble/edit', $data);
        $this->load->view('partials/footer');
    }

    public function update()
    {
        if ($this->input->server('REQUEST_METHOD') !== 'POST') {
            redirect('ver_crispy_bubble');
        }

        $uuid = $this->input->post('uuid');
        $row  = $this->ver_crispy_bubble_model->get_by_uuid($uuid);
        if (!$row) {
            show_404();
        }
        $is_audit = ((int) $row->is_audit === 1);
        $izin = $is_audit ? 'can access audit page' : 'can access edit button';
        if (!can_access($izin)) {
            show_error('Akses ditolak!!!', 403);
        }

    // Upload gambar baru (hanya kolom yang ada file barunya)
        $gambar = $this->_upload_gambar();
        if (is_string($gambar)) {
            $this->session->set_flashdata('error_msg', $gambar);
            redirect('ver_crispy_bubble/edit/' . $uuid);
        }

        $username = $this->session->userdata('nama');
        $ok = $is_audit
        ? $this->ver_crispy_bubble_model->update_audit($uuid, $gambar)
        : $this->ver_crispy_bubble_model->update($uuid, $username, $gambar);

        if ($ok) {
        // Hapus gambar lama hanya jika tidak dipakai baris lain (data real / salinan audit)
            foreach ($gambar as $kolom => $path) {
                $lama = $row->$kolom;
                if (!empty($lama) && $lama !== $path) {
                    $dipakai = $this->db->where($kolom, $lama)->count_all_results('ver_crispy_bubble');
                    if ($dipakai === 0 && is_file(FCPATH . $lama)) {
                        unlink(FCPATH . $lama);
                    }
                }
            }

            $this->session->set_flashdata('success_msg', $is_audit
                ? 'Data Audit Verifikasi Proses Produksi berhasil di Update'
                : 'Data Verifikasi Proses Produksi berhasil diupdate');
            redirect($is_audit ? 'ver_crispy_bubble/audit' : 'ver_crispy_bubble');
        }

    // Gagal simpan: buang file baru yang sudah terlanjur diupload
        foreach ($gambar as $path) {
            if (is_file(FCPATH . $path)) {
                unlink(FCPATH . $path);
            }
        }

        $this->session->set_flashdata('error_msg', $is_audit
            ? 'Data Audit Verifikasi Proses Produksi gagal di Update'
            : 'Gagal update data Verifikasi Proses Produksi');
        redirect('ver_crispy_bubble/edit/' . $uuid);
    }

        // Halaman audit
    public function audit()
    {
        $this->ver_crispy_bubble_model->set_audit_mode(true);  

        if ($this->input->method() === 'post') {
            return $this->datatable_ssr->run($this->ver_crispy_bubble_model, 'format_audit_datatable_row');
        }

        $data = array('active_nav' => 'ver_crispy_bubble');
        $this->load->view('partials/head', $data);
        $this->load->view('ver_crispy_bubble/audit', $data);
        $this->load->view('partials/footer');
    }

// Dipanggil saat tombol edit di halaman audit diklik pada data yang belum punya salinan
    public function copy_to_audit($uuid)
    {
        $clone = $this->ver_crispy_bubble_model->copy_to_audit($uuid);
        if (!$clone) {
           $this->session->set_flashdata('error_msg', 'Gagal membuat salinan data audit.');
           redirect('ver_crispy_bubble/audit');
       }
       redirect('ver_crispy_bubble/edit/' . $clone->uuid);
   }

    /* =====================================================
     * BAGIAN 5 : HAPUS (SAMPAH) & PULIHKAN
     * ===================================================== */

    public function hapus($uuid)
    {
        if ($this->ver_crispy_bubble_model->delete($uuid)) {
            $this->session->set_flashdata('success_msg', 'Data berhasil dipindah ke sampah');
        } else {
            $this->session->set_flashdata('error_msg', 'Gagal menghapus data');
        }
        redirect('ver_crispy_bubble');
    }

    public function trash()
    {
        // harus dipanggil SEBELUM datatable_ssr->run()
        $this->ver_crispy_bubble_model->set_trash_mode(true);

        if ($this->input->method() === 'post') {
            return $this->datatable_ssr->run($this->ver_crispy_bubble_model, 'format_trash_row');
        }

        $data = array('active_nav' => 'ver_crispy_bubble');
        $this->load->view('partials/head', $data);
        $this->load->view('ver_crispy_bubble/trash', $data);
        $this->load->view('partials/footer');
    }

    public function restore($uuid)
    {
        if ($this->ver_crispy_bubble_model->restore($uuid)) {
            $this->session->set_flashdata('success_msg', 'Data berhasil dipulihkan');
        } else {
            $this->session->set_flashdata('error_msg', 'Gagal memulihkan data');
        }
        redirect('ver_crispy_bubble/trash');
    }

    /* =====================================================
     * BAGIAN 6 : RINGKASAN & HITUNG DATA BELUM
     * ===================================================== */

    public function summary()
    {
        $s = $this->ver_crispy_bubble_model->get_summary($this->input->get('tanggal'));
        $this->output->set_content_type('application/json')->set_output(json_encode($s));
    }

    // Dipakai pop up "Diketahui Semua"
    public function count_belum()
    {
        $tanggal = (string) $this->input->get('tanggal');

        $jenis   = ($this->input->get('jenis') === 'spv') ? 'spv' : 'produksi';

        $this->output->set_content_type('application/json')->set_output(json_encode(array(
            'jumlah' => (int) $this->ver_crispy_bubble_model->count_belum($tanggal, $jenis),
        )));
    }

    /* =====================================================
     * BAGIAN 7 : VERIFIKASI PRODUKSI (SATU DATA & MULTI PER TANGGAL)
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

        $ok = $this->ver_crispy_bubble_model->update_produksi($uuid, $status, $nama);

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

        $jumlah = $this->ver_crispy_bubble_model->update_produksi_by_tanggal($tanggal, $status, $nama);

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

        $ok = $this->ver_crispy_bubble_model->update_spv($uuid, $status, $nama);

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

        $jumlah = $this->ver_crispy_bubble_model->update_spv_by_tanggal($tanggal, $status, $nama);

        return $jumlah > 0
        ? $this->_json(true, $jumlah . ' Data berhasil disetujui Supervisor pada tanggal ' . $tanggal)
        : $this->_json(false, 'Tidak ada data yang siap disetujui Supervisor untuk tanggal ' . $tanggal);
    }

    /* =====================================================
     * BAGIAN 8 : CETAK EXCEL
     * ===================================================== */

    // Huruf kolom Excel dari nomor (1 = A)
    private function col_letter($index)
    {
        $letters = '';
        while ($index > 0) {
            $index--;
            $letters = chr(65 + ($index % 26)) . $letters;
            $index = floor($index / 26);
        }
        return $letters;
    }

    // Tulis nilai "a,b,c" ke sel berurutan mulai kolom tertentu (maks. kolom M), lanjut ke baris berikutnya
    private function write_with_offset($sheet, $startingRow, $startingColumn, $data)
    {
        $values        = explode(',', $data);
        $currentColumn = ord($startingColumn);
        $currentRow    = $startingRow;
        $maxColumn     = ord('M');

        foreach ($values as $value) {
            if ($currentColumn > $maxColumn) {
                $currentColumn = ord('A');
                $currentRow++;
            }
            $sheet->setCellValue(chr($currentColumn) . $currentRow, trim($value));
            $currentColumn++;
        }
    }

    // Template hanya punya 2 baris (29-30) x 3 kolom per batch.
    // Bila dimensinya lebih dari satu, tiap sel berisi "panjang / lebar / tebal" per sampel.
    private function write_dimensi($sheet, $teks)
    {
        $nama  = array();
        $nilai = array();
        foreach (preg_split('/\r?\n/', $teks) as $baris) {
            $p = array_map('trim', explode(',', $baris));
            // format bernama: "Nama, 24 nilai"; format lama: 24 nilai
            $nama[]  = (count($p) > 24 && preg_match('/[A-Za-z]/', $p[0])) ? array_shift($p) : 'Diameter';
            $nilai[] = array_slice($p, 0, 24);
        }

        $columnSets = array(array('B', 'C', 'D'), array('E', 'F', 'G'), array('H', 'I', 'J'), array('K', 'L', 'M'));
        for ($i = 0; $i < 24; $i++) {
            $isi = array();
            foreach ($nilai as $v) {
                $isi[] = isset($v[$i]) ? $v[$i] : '';
            }
            $gabung = implode('', $isi) === '' ? '' : implode(' / ', array_map(function ($x) { return $x === '' ? '-' : $x; }, $isi));
            $cell   = $columnSets[intdiv($i, 6)][$i % 3] . (29 + (($i % 6) < 3 ? 0 : 1));
            $sheet->setCellValue($cell, $gabung);
            if (count($nilai) > 1) {
                $sheet->getStyle($cell)->getAlignment()->setShrinkToFit(true);
            }
        }
        if (count($nilai) > 1) {
            $sheet->setCellValue('A29', implode(' / ', $nama));
        }
    }

    public function print_multiple_excel()
    {
        // Get the selected UUIDs from the query string (GET request)
        $selected_uuids = explode(',', (string) $this->input->get('uuids'));

        // Path to your Excel template
        $filePath = FCPATH . 'assets/excel/FM QB 15 unregistered Verifikasi Proses Produksi (Crispy Bubble).xlsx';
        $spreadsheet = IOFactory::load($filePath);
        $sheet = $spreadsheet->getActiveSheet();

        // Set company name
        $sheet->setCellValue('A1', 'PT Charoen Pokphand Indonesia');

        // Initialize variables
        $dateSet = false;
        $productSet = false;
        $shiftArray = [];
        $catatanString = '';
        $allData = [];
        $startingRow = 9;
        $kolomSpv = 'L'; 

        // Process selected UUIDs
        if (!empty($selected_uuids)) {
            foreach ($selected_uuids as $uuid) {
                $data = $this->ver_crispy_bubble_model->get_by_uuid($uuid);
                if (!empty($data)) {
                    $allData[] = $data;
                }
            }

            // Sort data by 'created_at'
            usort($allData, function ($a, $b) {
                return strtotime($a->created_at) - strtotime($b->created_at);
            });

            // Loop through sorted data and write to the Excel sheet
            foreach ($allData as $data) {
                $startingRow = 9;

                // Set date and product
                if (!$dateSet || !empty($data->date)) {
                    $sheet->setCellValue('A7', 'Hari / Tanggal : ' . ($data->date ?? ''));
                    $dateSet = true;
                }

                if (!$productSet || !empty($data->nama_produk)) {
                    $sheet->setCellValue('E7', 'Nama Produk : ' . ($data->nama_produk ?? ''));
                    $productSet = true;
                }

                // Set unique shift values
                if (!empty($data->shift) && !in_array($data->shift, $shiftArray)) {
                    $shiftArray[] = $data->shift;
                }

                // Write main data vertically starting at the current row
                $items = explode(',', $data->jenis_produk ?? '');
                $sheet->setCellValue('B' . $startingRow, trim($items[0] ?? ''));
                $sheet->setCellValue('H' . $startingRow, trim($items[1] ?? ''));

                // Explicitly set kode_produksi and split if there are multiple values
                if (!empty($data->kode_produksi)) {
                    $kode_produksi_values = explode(',', $data->kode_produksi);

                    // Kolom-kolom yang akan diisi
                    $columns = ['B', 'E', 'H', 'K'];

                    // Iterasi melalui nilai-nilai kode produksi
                    foreach ($kode_produksi_values as $index => $value) {
                        if (isset($columns[$index])) {
                            $sheet->setCellValue($columns[$index] . ($startingRow + 1), trim($value));
                        }
                    }
                }
                // Explicitly set best_before and split if there are multiple values
                if (!empty($data->best_before)) {
                    $best_before_values = explode(',', $data->best_before);

                    // Kolom-kolom yang akan diisi
                    $columns = ['B', 'E', 'H', 'K'];

                    // Iterasi melalui nilai-nilai best_before
                    foreach ($best_before_values as $index => $value) {
                        if (isset($columns[$index])) {
                            $sheet->setCellValue($columns[$index] . ($startingRow + 2), trim($value));
                        }
                    }
                }

                // Other sheet data
                $sheet->setCellValue('B' . ($startingRow + 3), $data->jam_mulai_proses_mixing ?? '');
                $sheet->setCellValue('E' . ($startingRow + 3), $data->jam_mulai_proses_mixing_2 ?? '');
                $sheet->setCellValue('H' . ($startingRow + 3), $data->jam_mulai_proses_mixing_3 ?? '');
                $sheet->setCellValue('K' . ($startingRow + 3), $data->jam_mulai_proses_mixing_4 ?? '');

                $this->write_with_offset($sheet, $startingRow + 6, 'A', $data->raw_material ?? ''); // Raw material in A15 to M15

                // Mixing 3 Menit Data
                // Mixing 3 Menit Data
                if (!empty($data->waktu_mixing_3_menit)) {
                    $mixing3Menit = explode(',', $data->waktu_mixing_3_menit);

                    // Kolom-kolom yang akan diisi
                    $columns = ['B', 'E', 'H', 'K'];

                    // Iterasi melalui nilai-nilai mixing 3 menit
                    foreach ($mixing3Menit as $index => $item) {
                        if (isset($columns[$index])) {
                            $sheet->setCellValue($columns[$index] . ($startingRow + 12), trim($item));
                        }
                    }
                }

                // Hasil Mixing Data
                if (!empty($data->hasil_mixing)) {
                    $hasilMixing = explode(',', $data->hasil_mixing);

                    // Kolom-kolom yang akan diisi
                    $columns = ['B', 'E', 'H', 'K'];

                    // Iterasi melalui nilai-nilai hasil mixing
                    foreach ($hasilMixing as $index => $item) {
                        if (isset($columns[$index])) {
                            $sheet->setCellValue($columns[$index] . ($startingRow + 13), trim($item));
                        }
                    }
                }

                // List of variables and their corresponding row offsets
                $variables = [
                    'suhu_proses_ekstruksi' => $startingRow + 15,
                    'main_transducer' => $startingRow + 16,
                    'feeder_transducer' => $startingRow + 17,
                    'cutter_transducer' => $startingRow + 18,
                    'visual' => $startingRow + 19,
                    // 'diameter_crispy_bubble' => $startingRow + 20, // Tetap pakai getColumnLetter_2
                    'speed_rotasi' => $startingRow + 23,
                    'suhu_proses_60_70' => $startingRow + 24,
                    'suhu_produk_50_60' => $startingRow + 25,
                    'kadar_air_produk' => $startingRow + 26,
                    'suhu_produk' => $startingRow + 33, // Tetap pakai getColumnLetter_2

                    'ukuran_ayakan' => $startingRow + 35,
                    'bulk_density' => $startingRow + 36, // Tetap pakai getColumnLetter_2
                    'kadar_air_produk_2' => $startingRow + 37,
                    'berat_produk_per_kemasan' => $startingRow + 43, // Tetap pakai getColumnLetter_2
                    'kondisi_kemasan' => $startingRow + 44, // Tetap pakai getColumnLetter_2
                ];

                // Kolom khusus untuk sebagian besar variabel
                $columns = ['B', 'E', 'H', 'K'];

                // Variabel yang harus tetap menggunakan getColumnLetter_2
                $excludedVariables = ['diameter_crispy_bubble', 'suhu_produk', 'bulk_density', 'berat_produk_per_kemasan', 'kondisi_kemasan'];

                // Loop through each variable and process its data
                foreach ($variables as $varName => $row) {
                    $values = isset($data->{$varName}) ? explode(',', $data->{$varName}) : [''];

                    // Gunakan kolom B, E, H, K untuk semua variabel kecuali yang dikecualikan
                    if (!in_array($varName, $excludedVariables)) {
                        foreach ($values as $index => $item) {
                            if (isset($columns[$index])) {
                                $sheet->setCellValue($columns[$index] . $row, trim($item));
                            }
                        }
                    } else {
                        // Gunakan getColumnLetter_2 untuk variabel yang dikecualikan
                        foreach ($values as $index => $item) {
                            $columnLetter = $this->col_letter(2 + $index); // Mulai dari kolom B (index 2)
                            $sheet->setCellValue($columnLetter . $row, trim($item));
                        }
                    }
                }

                // Dimensi (diameter, atau panjang / lebar / tebal)
                $this->write_dimensi($sheet, (string) ($data->diameter_crispy_bubble ?? ''));


                // Rasa
                $sheet->setCellValue('B37', $data->rasa_1 ?? '');
                $sheet->setCellValue('E37', $data->rasa_2 ?? '');
                $sheet->setCellValue('H37', $data->rasa_3 ?? '');
                $sheet->setCellValue('K37', $data->rasa_4 ?? '');


                // Aroma
                $sheet->setCellValue('B38', $data->aroma_1 ?? '');
                $sheet->setCellValue('E38', $data->aroma_2 ?? '');
                $sheet->setCellValue('H38', $data->aroma_3 ?? '');
                $sheet->setCellValue('K38', $data->aroma_4 ?? '');


                // Tekstur
                $sheet->setCellValue('B39', $data->tekstur_1 ?? '');
                $sheet->setCellValue('E39', $data->tekstur_2 ?? '');
                $sheet->setCellValue('H39', $data->tekstur_3 ?? '');
                $sheet->setCellValue('K39', $data->tekstur_4 ?? '');


                // Warna
                $sheet->setCellValue('B40', $data->warna_1 ?? '');
                $sheet->setCellValue('E40', $data->warna_2 ?? '');
                $sheet->setCellValue('H40', $data->warna_3 ?? '');
                $sheet->setCellValue('K40', $data->warna_4 ?? '');


                $sheet->setCellValue('B47', $data->jam_selesai_proses_pengayakan_1 ?? '');
                $sheet->setCellValue('E47', $data->jam_selesai_proses_pengayakan_2 ?? '');
                $sheet->setCellValue('H47', $data->jam_selesai_proses_pengayakan_3 ?? '');
                $sheet->setCellValue('K47', $data->jam_selesai_proses_pengayakan_4 ?? '');

                if (!empty($data->gambar_1) && file_exists(FCPATH . $data->gambar_1)) {
                    $drawing = new Drawing();
                    $drawing->setPath(FCPATH . $data->gambar_1); // Full path to the image
                    $drawing->setCoordinates('B49'); // Cell to place the image
                    $drawing->setWidth(100); // Adjust width (optional)
                    $drawing->setHeight(100); // Adjust height (optional)
                    $drawing->setWorksheet($sheet);
                }

                // Insert the second image at cell E48
                if (!empty($data->gambar_2) && file_exists(FCPATH . $data->gambar_2)) {
                    $drawing = new Drawing();
                    $drawing->setPath(FCPATH . $data->gambar_2); // Full path to the image
                    $drawing->setCoordinates('E49'); // Cell to place the image
                    $drawing->setWidth(100); // Adjust width (optional)
                    $drawing->setHeight(100); // Adjust height (optional)
                    $drawing->setWorksheet($sheet);
                }

                if (!empty($data->gambar_3) && file_exists(FCPATH . $data->gambar_3)) {
                    $drawing = new Drawing();
                    $drawing->setPath(FCPATH . $data->gambar_3); // Full path to the image
                    $drawing->setCoordinates('H49'); // Cell to place the image
                    $drawing->setWidth(100); // Adjust width (optional)
                    $drawing->setHeight(100); // Adjust height (optional)
                    $drawing->setWorksheet($sheet);
                }

                // Insert the second image at cell E48
                if (!empty($data->gambar_4) && file_exists(FCPATH . $data->gambar_4)) {
                    $drawing = new Drawing(); 
                    $drawing->setPath(FCPATH . $data->gambar_4); // Full path to the image
                    $drawing->setCoordinates('K49'); // Cell to place the image
                    $drawing->setWidth(100); // Adjust width (optional)
                    $drawing->setHeight(100); // Adjust height (optional)
                    $drawing->setWorksheet($sheet);
                }

                $startingRow = 55;
                $currentRow = $startingRow;

                // Add catatan values into separate rows
                if (!empty($data->catatan)) {
                    $catatanArray = explode(',', $data->catatan); // Split multiple values by comma
                    foreach ($catatanArray as $catatan) {
                        $sheet->setCellValue('C' . $currentRow, trim($catatan)); // Set value in the current row
                        $currentRow++; // Move to the next row
                    }
                }

                if (!empty($data->nama)) {
                    $sheet->setCellValue('A68', $data->nama);
                }
                // Nama Produksi hanya terisi jika sudah diketahui Produksi
                if ((int) $data->status_produksi === 1 && !empty($data->produksi)) {
                    $sheet->setCellValue('F68', $data->produksi);
                }
                // Nama Supervisor hanya terisi jika sudah disetujui SPV
                if ((int) $data->status_spv === 1 && !empty($data->supervisor)) {
                    $sheet->setCellValue($kolomSpv . '68', $data->supervisor);
                }
            }

            // Set final unique shift values and concatenated catatan
            $sheet->setCellValue('D7', implode(', ', $shiftArray));
            // QR (dari data terakhir, dibuat di memori, tidak disimpan)
            $last = end($allData);
            if ($last) {
                if (!empty($last->nama)) {
                    $qr = $this->qr_image("Diperiksa secara digital oleh QC Inspector {$last->nama} di tanggal {$last->created_at}");
                    $qr->setCoordinates('A63');
                    $qr->setWorksheet($sheet);
                }
                if ((int) $last->status_produksi === 1) {
                    $qr = $this->qr_image("Diketahui secara digital oleh Foreman/Forelady Produksi {$last->produksi} di tanggal {$last->tgl_produksi}");
                    $qr->setCoordinates('F63');
                    $qr->setWorksheet($sheet);
                }
                if ((int) $last->status_spv === 1) {
                    $qr = $this->qr_image("Disahkan secara digital oleh Supervisor {$last->supervisor} di tanggal {$last->tgl_spv}");
                    $qr->setCoordinates($kolomSpv . '63');
                    $qr->setWorksheet($sheet);
                }
            }
        }

        // Set writer and output file
        $writer = IOFactory::createWriter($spreadsheet, 'Xls');
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="ver_crispy_bubble_Multiple_Report.xls"');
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
        $drawing->setHeight(50);
        return $drawing;
    }
}