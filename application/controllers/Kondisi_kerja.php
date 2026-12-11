<?php
defined('BASEPATH') or exit('No direct script access allowed');
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Worksheet\MemoryDrawing;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelHigh;

class Kondisi_kerja extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('kondisi_kerja_model');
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
            return $this->datatable_ssr->run($this->kondisi_kerja_model, 'format_datatable_row');
        }

        $data = array('active_nav' => 'kondisi_kerja');
        $this->load->view('partials/head', $data);
        $this->load->view('kondisi_kerja/kondisi_kerja', $data);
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
            $insert   = $this->kondisi_kerja_model->insert($username);

            if ($insert) {
                $this->session->set_flashdata('success_msg', 'Data Kondisi Kerja Selama Produksi berhasil disimpan');
            } else {
                $this->session->set_flashdata('error_msg', 'Gagal menyimpan data Kondisi Kerja Selama Produksi');
            }
            redirect('kondisi_kerja');
        }

        // Jika bukan POST -> tampilkan form tambah
        $data = array(
            'kondisi_kerja' => $this->kondisi_kerja_model->get_all(),
            'active_nav'    => 'kondisi_kerja',
        );
        $this->load->view('partials/head', $data);
        $this->load->view('kondisi_kerja/create', $data);
        $this->load->view('partials/footer');
    }

    /* =====================================================
     * BAGIAN 3 : EDIT & UPDATE DATA
     * ===================================================== */
    // Tampilkan form edit
    public function edit($uuid)
    {
        $row = $this->kondisi_kerja_model->get_by_uuid($uuid);
        if (!$row) {
            show_404();
        }
        $izin = ((int) $row->is_audit === 1) ? 'can access audit page' : 'can access edit button';
        if (!can_access($izin)) {
            show_error('Akses ditolak!!!', 403);
        }

        $standar = [];

        if ((int) $row->is_audit === 1) {
            $this->load->model('Master_audit_model');

            foreach ($this->Master_audit_model->get_active_by_form('kondisi_kerja') as $rule) {
                $standar[$rule->field_name] = $rule->standard_value;
            }
        }

        $data['data']   = $row;
        $data['standar'] = $standar;
        $this->load->view('partials/head', $data);
        $this->load->view('kondisi_kerja/edit', $data);
        $this->load->view('partials/footer');
    }

    public function update()
    {
        if ($this->input->server('REQUEST_METHOD') !== 'POST') {
            redirect('kondisi_kerja');
        }

        $uuid = $this->input->post('uuid');
        $row  = $this->kondisi_kerja_model->get_by_uuid($uuid);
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
        ? $this->kondisi_kerja_model->update_audit($uuid)
        : $this->kondisi_kerja_model->update($uuid, $username);

        if ($ok) {
            $this->session->set_flashdata('success_msg', $is_audit
                ? 'Data Audit Kondisi Kerja Selama Produksi berhasil di Update'
                : 'Data Kondisi Kerja Selama Produksi berhasil diupdate');
            redirect($is_audit ? 'kondisi_kerja/audit' : 'kondisi_kerja');
        }

        $this->session->set_flashdata('error_msg', $is_audit
            ? 'Data Audit Kondisi Kerja Selama Produksi gagal di Update'
            : 'Gagal update data Kondisi Kerja Selama Produksi');
        redirect('kondisi_kerja/edit/' . $uuid);
    }

        // Halaman audit
    public function audit()
    {
        $this->kondisi_kerja_model->set_audit_mode(true);  

        if ($this->input->method() === 'post') {
            return $this->datatable_ssr->run($this->kondisi_kerja_model, 'format_audit_datatable_row');
        }

        $data = array('active_nav' => 'kondisi_kerja');
        $this->load->view('partials/head', $data);
        $this->load->view('kondisi_kerja/audit', $data);
        $this->load->view('partials/footer');
    }

// Dipanggil saat tombol edit di halaman audit diklik pada data yang belum punya salinan
    public function copy_to_audit($uuid)
    {
        $clone = $this->kondisi_kerja_model->copy_to_audit($uuid);
        if (!$clone) {
           $this->session->set_flashdata('error_msg', 'Gagal membuat salinan data audit.');
           redirect('kondisi_kerja/audit');
       }
       redirect('kondisi_kerja/edit/' . $clone->uuid);
   }

    /* =====================================================
     * BAGIAN 4 : HAPUS (SAMPAH) & PULIHKAN
     * ===================================================== */

    public function hapus($uuid)
    {
        if ($this->kondisi_kerja_model->delete($uuid)) {
            $this->session->set_flashdata('success_msg', 'Data berhasil dipindah ke sampah');
        } else {
            $this->session->set_flashdata('error_msg', 'Gagal menghapus data');
        }
        redirect('kondisi_kerja');
    }

    public function trash()
    {
        // harus dipanggil SEBELUM datatable_ssr->run()
        $this->kondisi_kerja_model->set_trash_mode(true);

        if ($this->input->method() === 'post') {
            return $this->datatable_ssr->run($this->kondisi_kerja_model, 'format_trash_row');
        }

        $data = array('active_nav' => 'kondisi_kerja');
        $this->load->view('partials/head', $data);
        $this->load->view('kondisi_kerja/trash', $data);
        $this->load->view('partials/footer');
    }

    public function restore($uuid)
    {
        if ($this->kondisi_kerja_model->restore($uuid)) {
            $this->session->set_flashdata('success_msg', 'Data berhasil dipulihkan');
        } else {
            $this->session->set_flashdata('error_msg', 'Gagal memulihkan data');
        }
        redirect('kondisi_kerja/trash');
    }

    /* =====================================================
     * BAGIAN 5 : RINGKASAN & HITUNG DATA BELUM
     * ===================================================== */

    // Ringkasan jumlah data (dipanggil setelah tabel digambar)
    public function summary()
    {
        $s = $this->kondisi_kerja_model->get_summary($this->input->get('tanggal'));
        $this->output->set_content_type('application/json')->set_output(json_encode($s));
    }

    // Dipakai pop up "Setujui Semua" / "Diketahui Semua"
    public function count_belum()
    {
        $jenis   = $this->input->get('jenis') === 'SPV' ? 'SPV' : 'Produksi';
        $tanggal = (string) $this->input->get('tanggal');

        $this->output->set_content_type('application/json')->set_output(json_encode(array(
            'jumlah' => (int) $this->kondisi_kerja_model->count_belum($jenis, $tanggal),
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

        $ok = $this->kondisi_kerja_model->update_spv($uuid, $status, $nama);

        return $ok
        ? $this->_json(true, 'Status verifikasi SPV berhasil disimpan')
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

        $ok = $this->kondisi_kerja_model->update_produksi($uuid, $status, $nama);

        return $ok
        ? $this->_json(true, 'Status verifikasi Produksi berhasil disimpan')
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

        $jumlah = $this->kondisi_kerja_model->update_spv_by_tanggal($tanggal, $status, $nama);

        return $jumlah > 0
        ? $this->_json(true, $jumlah . ' data berhasil diproses SPV pada tanggal ' . date('d-m-Y', strtotime($tanggal)))
        : $this->_json(false, 'Tidak ada data SPV yang belum diproses pada tanggal ' . date('d-m-Y', strtotime($tanggal)));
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

        $jumlah = $this->kondisi_kerja_model->update_produksi_by_tanggal($tanggal, $status, $nama);

        return $jumlah > 0
        ? $this->_json(true, $jumlah . ' data berhasil diproses Produksi pada tanggal ' . date('d-m-Y', strtotime($tanggal)))
        : $this->_json(false, 'Tidak ada data Produksi yang belum diproses pada tanggal ' . date('d-m-Y', strtotime($tanggal)));
    }

    /* =====================================================
     * BAGIAN 7 : CETAK EXCEL (QR dibuat di memori, tidak disimpan)
     * ===================================================== */

    // Pecah nilai kondisi/problem/tindakan menjadi array.
// Mendukung format koma ("OK, TIDAK OK") dan JSON ({"a":"OK","b":"TIDAK OK"})
    private function _pecah($nilai)
    {
        $nilai = trim((string) $nilai);

        if ($nilai !== '' && ($nilai[0] === '{' || $nilai[0] === '[')) {
            $json = json_decode($nilai, true);
            if (is_array($json)) {
                return array_map('strval', array_values($json));
            }
        }

        return explode(',', $nilai);
    }

    public function print_multiple_excel()
    {
        // Langkah 1: ambil data berdasarkan uuid yang dicentang
        $selected_uuids = explode(',', (string) $this->input->get('uuids'));
        $allData = array();
        foreach ($selected_uuids as $uuid) {
            $row = $this->kondisi_kerja_model->get_by_uuid($uuid);
            if (!empty($row)) {
                $allData[] = $row;
            }
        }

        if (empty($allData)) {
            $this->session->set_flashdata('error_msg', 'Data yang dipilih tidak ditemukan');
            redirect('kondisi_kerja');
        }

        // Langkah 2: urutkan dari yang paling lama
        usort($allData, function ($a, $b) {
            return strtotime($a->created_at) - strtotime($b->created_at);
        });

        // Langkah 3: buka template Excel
        $spreadsheet = IOFactory::load(FCPATH . 'assets/excel/Kondisi Kerja Selama Produksi.xlsx');
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'PT Charoen Pokphand Indonesia');

        // Langkah 4: isi baris data (mulai baris 11, tiap data memakai 2 baris)
        $shiftArray = array();
        $areaArray  = array();
        $row = 11;

        foreach ($allData as $data) {
            if (!empty($data->date)) {
                $sheet->setCellValue('A6', 'Hari / Tanggal : ' . date('l, d-m-Y', strtotime($data->date)));
            }

            if (!empty($data->shift) && !in_array($data->shift, $shiftArray)) {
                $shiftArray[] = $data->shift;
            }
            if (!empty($data->area) && !in_array($data->area, $areaArray)) {
                $areaArray[] = $data->area;
            }

            // Pukul (digabung 2 baris)
            $sheet->mergeCells('A' . $row . ':A' . ($row + 1));
            $sheet->setCellValue('A' . $row, !empty($data->pukul) ? date('H:i', strtotime($data->pukul)) : '');
            $sheet->getStyle('A' . $row)->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER)
            ->setVertical(Alignment::VERTICAL_CENTER);

            $kondisiArray  = $this->_pecah($data->kondisi);
            $problemArray  = $this->_pecah($data->problem);
            $tindakanArray = $this->_pecah($data->tindakan_koreksi);

            for ($i = 0; $i < 2; $i++) {
                $r       = $row + $i;
                $kondisi = isset($kondisiArray[$i]) ? trim($kondisiArray[$i]) : '';

                if (stripos($kondisi, 'OK') !== false) {
                    if (stripos($kondisi, 'TIDAK OK') !== false) {
                        $sheet->setCellValue('D' . $r, '✔');
                    } else {
                        $sheet->setCellValue('C' . $r, '✔');
                    }
                } else {
                    $sheet->setCellValue('C' . $r, $kondisi);
                }

                $sheet->setCellValue('E' . $r, isset($problemArray[$i]) ? trim($problemArray[$i]) : '');
                $sheet->setCellValue('F' . $r, isset($tindakanArray[$i]) ? trim($tindakanArray[$i]) : '');

                // Paraf QC (data dibuat oleh QC) dan paraf Produksi (jika sudah diketahui)
                $sheet->setCellValue('G' . $r, '✔');
                $sheet->setCellValue('H' . $r, ((int) $data->status_produksi === 1) ? '✔' : '');
            }

            $row += 2;
        }

        // Langkah 5: isi shift, area, nama QC & supervisor (dari data terakhir)
        $last = end($allData);

        $sheet->setCellValue('E6', 'Shift : ' . implode(', ', $shiftArray));
        $sheet->setCellValue('F6', 'Area Produksi : ' . implode(', ', $areaArray));

        if (!empty($last->nama)) {
            $sheet->setCellValue('A54', $last->nama);
        }
        if ((int) $last->status_spv === 1 && !empty($last->supervisor)) {
            $sheet->setCellValue('G54', $last->supervisor);
        }

        // Langkah 6: QR code dari data terakhir (dibuat di memori, tidak disimpan)
        if (!empty($last->nama)) {
            $qr = $this->qr_image("Diperiksa secara digital oleh QC Inspector {$last->nama} di tanggal {$last->created_at}");
            $qr->setCoordinates('A49');
            $qr->setWorksheet($sheet);
        }

        if ((int) $last->status_spv === 1) {
            $qr = $this->qr_image("Diverifikasi secara digital oleh Supervisor {$last->supervisor} di tanggal {$last->tgl_spv}");
            $qr->setCoordinates('G49');
            $qr->setWorksheet($sheet);
        }

        // Langkah 7: kirim file ke browser
        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="kondisi_kerja_CB.xlsx"');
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