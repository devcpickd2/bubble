<?php
defined('BASEPATH') or exit('No direct script access allowed');
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\MemoryDrawing;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelHigh;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class Keb_produksi extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('keb_produksi_model');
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
            'audit'                     => 'can access audit page',
            'copy_to_audit'             => 'can access audit page',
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
            return $this->datatable_ssr->run($this->keb_produksi_model, 'format_datatable_row');
        }

        $data = array('active_nav' => 'keb_produksi');
        $this->load->view('partials/head', $data);
        $this->load->view('keb_produksi/keb_produksi', $data);
        $this->load->view('partials/footer');
    }

    /* =====================================================
     * BAGIAN 2 : TAMBAH DATA
     * ===================================================== */

    public function tambah()
    {
        // Jika form dikirim (POST) -> simpan data
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $username = $this->session->userdata('nama');
            $insert   = $this->keb_produksi_model->insert($username);

            if ($insert) {
                $this->session->set_flashdata('success_msg', 'Data Kebersihan Ruang Produksi berhasil disimpan');
            } else {
                $this->session->set_flashdata('error_msg', 'Gagal menyimpan data Kebersihan Ruang Produksi');
            }
            redirect('keb_produksi');
        }

        // Jika bukan POST -> tampilkan form tambah
        $data = array(
            'keb_produksi' => $this->keb_produksi_model->get_all(),
            'active_nav'   => 'keb_produksi',
        );
        $this->load->view('partials/head', $data);
        $this->load->view('keb_produksi/create', $data);
        $this->load->view('partials/footer');
    }

    /* =====================================================
     * BAGIAN 3 : EDIT & UPDATE DATA
     * ===================================================== */

    // Tampilkan form edit
    public function edit($uuid)
    {
        $row = $this->keb_produksi_model->get_by_uuid($uuid);
        if (!$row) {
            show_404();
        }
        $izin = ((int) $row->is_audit === 1) ? 'can access audit page' : 'can access edit button';
        if (!can_access($izin)) {
            show_error('Akses ditolak!!!', 403);
        }

        $standar_kondisi = null;

        if ((int) $row->is_audit === 1) {
            $this->load->model('Master_audit_model');

            foreach ($this->Master_audit_model->get_active_by_form('keb_produksi') as $rule) {
                if ($rule->field_name === 'kondisi') {
                    $standar_kondisi = (string) $rule->standard_value;
                }
            }
        }

        $data['data']            = $row;
        $data['standar_kondisi'] = $standar_kondisi;
        $this->load->view('partials/head', $data);
        $this->load->view('keb_produksi/edit', $data);
        $this->load->view('partials/footer');
    }

    public function update()
    {
        if ($this->input->server('REQUEST_METHOD') !== 'POST') {
            redirect('keb_produksi');
        }

        $uuid = $this->input->post('uuid');
        $row  = $this->keb_produksi_model->get_by_uuid($uuid);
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
        ? $this->keb_produksi_model->update_audit($uuid)
        : $this->keb_produksi_model->update($uuid, $username);

        if ($ok) {
            $this->session->set_flashdata('success_msg', $is_audit
                ? 'Data Audit Kebersihan Ruang Produksi berhasil di Update'
                : 'Data Kebersihan Ruang Produksi berhasil diupdate');
            redirect($is_audit ? 'keb_produksi/audit' : 'keb_produksi');
        }

        $this->session->set_flashdata('error_msg', $is_audit
            ? 'Data Audit Kebersihan Ruang Produksi gagal di Update'
            : 'Gagal update data Kebersihan Ruang Produksi');
        redirect('keb_produksi/edit/' . $uuid);
    }

        // Halaman audit
    public function audit()
    {
        $this->keb_produksi_model->set_audit_mode(true);

        if ($this->input->method() === 'post') {
            return $this->datatable_ssr->run($this->keb_produksi_model, 'format_audit_datatable_row');
        }

        $data = array('active_nav' => 'keb_produksi');
        $this->load->view('partials/head', $data);
        $this->load->view('keb_produksi/audit', $data);
        $this->load->view('partials/footer');
    }

    // Dipanggil saat tombol edit di halaman audit diklik pada data yang belum punya salinan
    public function copy_to_audit($uuid)
    {
        $clone = $this->keb_produksi_model->copy_to_audit($uuid);
        if (!$clone) {
            $this->session->set_flashdata('error_msg', 'Gagal membuat salinan data audit.');
            redirect('keb_produksi/audit');
        }
        redirect('keb_produksi/edit/' . $clone->uuid);
    }

    /* =====================================================
     * BAGIAN 4 : HAPUS (SAMPAH) & PULIHKAN
     * ===================================================== */

    public function hapus($uuid)
    {
        if ($this->keb_produksi_model->delete($uuid)) {
            $this->session->set_flashdata('success_msg', 'Data berhasil dipindah ke sampah');
        } else {
            $this->session->set_flashdata('error_msg', 'Gagal menghapus data');
        }
        redirect('keb_produksi');
    }

    public function trash()
    {
        // harus dipanggil SEBELUM datatable_ssr->run()
        $this->keb_produksi_model->set_trash_mode(true);

        if ($this->input->method() === 'post') {
            return $this->datatable_ssr->run($this->keb_produksi_model, 'format_trash_row');
        }

        $data = array('active_nav' => 'keb_produksi');
        $this->load->view('partials/head', $data);
        $this->load->view('keb_produksi/trash', $data);
        $this->load->view('partials/footer');
    }

    public function restore($uuid)
    {
        if ($this->keb_produksi_model->restore($uuid)) {
            $this->session->set_flashdata('success_msg', 'Data berhasil dipulihkan');
        } else {
            $this->session->set_flashdata('error_msg', 'Gagal memulihkan data');
        }
        redirect('keb_produksi/trash');
    }

    /* =====================================================
     * BAGIAN 5 : RINGKASAN & HITUNG DATA BELUM
     * ===================================================== */

    // Ringkasan jumlah data (dipanggil setelah tabel digambar)
    public function summary()
    {
        $s = $this->keb_produksi_model->get_summary($this->input->get('tanggal'));
        $this->output->set_content_type('application/json')->set_output(json_encode($s));
    }

    // Dipakai pop up "Setujui Semua" / "Diketahui Semua"
    public function count_belum()
    {
        $jenis   = $this->input->get('jenis') === 'SPV' ? 'SPV' : 'Produksi';
        $tanggal = (string) $this->input->get('tanggal');

        $this->output->set_content_type('application/json')->set_output(json_encode(array(
            'jumlah' => (int) $this->keb_produksi_model->count_belum($jenis, $tanggal),
        )));
    }

    /* =====================================================
     * BAGIAN 6 : VERIFIKASI (SATU DATA & MULTI PER TANGGAL)
     * Status: 0 = Created, 1 = Verified, 2 = Not Verified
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

        $ok = $this->keb_produksi_model->update_spv($uuid, $status, $nama);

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

        $ok = $this->keb_produksi_model->update_produksi($uuid, $status, $nama);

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

        $jumlah = $this->keb_produksi_model->update_spv_by_tanggal($tanggal, $status, $nama);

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

        $jumlah = $this->keb_produksi_model->update_produksi_by_tanggal($tanggal, $status, $nama);

        return $jumlah > 0
        ? $this->_json(true, $jumlah . ' Data berhasil diketahui pada tanggal ' . $tanggal)
        : $this->_json(false, 'Semua data sudah diketahui Produksi untuk tanggal ' . $tanggal);
    }

    /* =====================================================
     * BAGIAN 7 : CETAK EXCEL (QR dibuat di memori, tidak disimpan)
     * ===================================================== */

    public function print_multiple_excel()
    {
        // Langkah 1: ambil data berdasarkan uuid yang dicentang
        $selected_uuids = explode(',', (string) $this->input->get('uuids'));
        $allData = array();
        foreach ($selected_uuids as $uuid) {
            $row = $this->keb_produksi_model->get_by_uuid($uuid);
            if (!empty($row)) {
                $allData[] = $row;
            }
        }

        if (empty($allData)) {
            $this->session->set_flashdata('error_msg', 'Data yang dipilih tidak ditemukan');
            redirect('keb_produksi');
        }

        // Langkah 2: urutkan dari yang paling lama
        usort($allData, function ($a, $b) {
            return strtotime($a->created_at) - strtotime($b->created_at);
        });

        // Langkah 3: buka template Excel
        $spreadsheet = IOFactory::load(FCPATH . 'assets/excel/Kebersihan Ruang Produksi.xlsx');
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'PT Charoen Pokphand Indonesia');

        // Mapping area -> baris sesuai template
        $mapping = [
            "Mixer" => [
                "Lantai" => 11, "Dinding" => 12, "Pintu_dan_Curtain" => 13, "Langit_-_langit" => 14,
                "Lampu_dan_Cover" => 15, "Mesin_Mixer" => 16, "Exhaust_fan" => 17,
            ],
            "Extruder" => [
                "Lantai" => 19, "Dinding" => 20, "Langit_-_langit" => 21, "Lampu_dan_Cover" => 22,
                "Mesin_Ekstruder" => 23, "Pisau_Ekstruder" => 24, "Mold_Plate" => 25,
            ],
            "Dryer" => [
                "Lantai" => 27, "Dinding" => 28, "Langit_-_langit" => 29, "Lampu_dan_Cover" => 30,
                "Mesin_Dryer" => 31, "Conveyor_dan_Cover_Dryer" => 32,
            ],
            "Cooler_dan_Sifter" => [
                "Lantai" => 34, "Dinding" => 35, "Langit_-_langit" => 36, "Lampu_dan_Cover" => 37,
                "Mesin_Sifter" => 38,
            ],
            "Packing" => [
                "Lantai" => 40, "Dinding" => 41, "Langit_-_langit" => 42, "Lampu_dan_Cover" => 43,
                "Conveyor_dan_Bucket_Elevator" => 44, "Mesin_Sealer" => 45,
            ],
        ];

        // Langkah 4: tanggal (hari bahasa Indonesia) dan shift
        $hariList = array(
            'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu',
        );
        $first = $allData[0];
        if (!empty($first->tanggal)) {
            $ts = strtotime($first->tanggal);
            $sheet->setCellValue('A6', 'Hari / Tanggal : ' . $hariList[date('l', $ts)] . ', ' . date('d-m-Y', $ts));
        }

        $shiftArray = array();
        foreach ($allData as $data) {
            if (!empty($data->shift) && !in_array($data->shift, $shiftArray)) {
                $shiftArray[] = $data->shift;
            }
        }
        $sheet->setCellValue('C6', 'Shift : ' . implode(', ', $shiftArray));

        // Langkah 5: isi tabel sesuai area_data (JSON)
        foreach ($allData as $data) {
            $area_data = json_decode((string) $data->area_data, true);
            if (!is_array($area_data)) {
                continue;
            }

            foreach ($area_data as $area => $items) {
                foreach ($items as $item => $val) {
                    if (!isset($mapping[$area][$item])) {
                        continue;
                    }
                    $row = $mapping[$area][$item];

                    if (!empty($val['bersih'])) {
                        $sheet->setCellValue('B' . $row, '✔');
                    }
                    if (!empty($val['kotor'])) {
                        $sheet->setCellValue('C' . $row, $val['kotor']);
                    }
                    if (!empty($val['keterangan'])) {
                        $sheet->setCellValue('D' . $row, $val['keterangan']);
                    }
                    if (!empty($val['tindakan'])) {
                        $sheet->setCellValue('E' . $row, $val['tindakan']);
                    }

                    $sheet->setCellValue('F' . $row, '✔'); // paraf QC (pembuat data)
                    $sheet->setCellValue('G' . $row, ((int) $data->status_spv === 1) ? '✔' : '');

                    $sheet->getStyle('B' . $row . ':G' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                }
            }
        }

        // Langkah 6: nama & QR code dari data terakhir (QR dibuat di memori, tidak disimpan)
        $last = end($allData);

        if (!empty($last->nama)) {
            $sheet->setCellValue('A59', $last->nama);

            $qr = $this->qr_image("Diperiksa secara digital oleh QC Inspector {$last->nama} di tanggal {$last->created_at}");
            $qr->setHeight(60);
            $qr->setOffsetX(120);
            $qr->setOffsetY(5);
            $qr->setCoordinates('A56');
            $qr->setWorksheet($sheet);
        }

        if ((int) $last->status_spv === 1 && !empty($last->supervisor)) {
            $sheet->setCellValue('E59', $last->supervisor);

            $qr = $this->qr_image("Diverifikasi secara digital oleh Supervisor {$last->supervisor} di tanggal {$last->tgl_spv}");
            $qr->setHeight(60);
            $qr->setOffsetX(120);
            $qr->setOffsetY(5);
            $qr->setCoordinates('E56');
            $qr->setWorksheet($sheet);
        }

        // Langkah 7: kirim file ke browser
        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="keb_produksi_Multiple_Report.xlsx"');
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