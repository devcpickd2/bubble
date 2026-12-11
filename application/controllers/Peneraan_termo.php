<?php
defined('BASEPATH') or exit('No direct script access allowed');
use PhpOffice\PhpSpreadsheet\IOFactory;

class Peneraan_termo extends CI_Controller
{ 
    public function __construct()
    {
        parent::__construct();
        $this->load->model('peneraan_termo_model');
        $this->load->model('login_model');
        $this->load->library('form_validation');
        $this->load->library('datatable_ssr');

        // Harus login dulu
        if (!$this->login_model->current_user()) {
            redirect('login');
        }

        $akses = [
            'tambah' => 'can access add button',
            'hapus'  => 'can access delete button',
            'trash'  => 'can access recycle',
            'restore' => 'can access recycle',
            'print_multiple_excel' => 'can access export excel',
            'verifikasi_spv'       => 'can access verify button',
            'verifikasi_multi_spv' => 'can access verify button',
        ];

        $method = $this->router->fetch_method();
        if (isset($akses[$method]) && !can_access($akses[$method])) {
            if (strpos($method, 'verifikasi') === 0) {
                echo json_encode(['status' => false, 'message' => 'Akses ditolak']);
                exit;
            }
            show_error('Akses ditolak', 403);
        }
    }

    /* =====================================================
     * BAGIAN 1 : HALAMAN INDEX
     * ===================================================== */

    public function index()
    {
        // Request dari DataTables (POST) -> kirim JSON
        if ($this->input->method() === 'post') {
            return $this->datatable_ssr->run($this->peneraan_termo_model, 'format_datatable_row');
        }

        $data = array('active_nav' => 'peneraan_termo');
        $this->load->view('partials/head', $data);
        $this->load->view('peneraan_termo/peneraan_termo', $data);
        $this->load->view('partials/footer');
    }

    /* =====================================================
     * BAGIAN 2 : TAMBAH DATA
     * ===================================================== */

    public function tambah()
    {
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $username = $this->session->userdata('nama');
            $insert   = $this->peneraan_termo_model->insert($username);

            if ($insert) {
                $this->session->set_flashdata('success_msg', 'Data Peneraan Thermometer berhasil disimpan');
            } else {
                $this->session->set_flashdata('error_msg', 'Gagal menyimpan data Peneraan Thermometer');
            }
            redirect('peneraan_termo');
        }

        $data = array(
            'peneraan_termo' => $this->peneraan_termo_model->get_all(),
            'active_nav'     => 'peneraan_termo',
        );
        $this->load->view('partials/head', $data);
        $this->load->view('peneraan_termo/create', $data);
        $this->load->view('partials/footer');
    }

    /* =====================================================
     * BAGIAN 3 : EDIT & UPDATE DATA
     * ===================================================== */

    public function edit($uuid)
    {
        $row = $this->peneraan_termo_model->get_by_uuid($uuid);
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

            foreach ($this->Master_audit_model->get_active_by_form('peneraan_termo') as $rule) {
                $standar[$rule->field_name] = $rule->standard_value;
            }
        }

        $data['data']    = $row;
        $data['standar'] = $standar;
        $this->load->view('partials/head', $data);
        $this->load->view('peneraan_termo/edit', $data);
        $this->load->view('partials/footer');
    }

    public function update()
    {
        if ($this->input->server('REQUEST_METHOD') !== 'POST') {
            redirect('peneraan_termo');
        }

        $uuid = $this->input->post('uuid');
        $row  = $this->peneraan_termo_model->get_by_uuid($uuid);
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
        ? $this->peneraan_termo_model->update_audit($uuid)
        : $this->peneraan_termo_model->update($uuid, $username);

        if ($ok) {
            $this->session->set_flashdata('success_msg', $is_audit
                ? 'Data Audit Peneraan Thermometer berhasil di Update'
                : 'Data Peneraan Thermometer berhasil diupdate');
            redirect($is_audit ? 'peneraan_termo/audit' : 'peneraan_termo');
        }

        $this->session->set_flashdata('error_msg', $is_audit
            ? 'Data Audit Kondisi Kerja Selama Produksi gagal di Update'
            : 'Gagal update data Kondisi Kerja Selama Produksi Produksi');
        redirect('peneraan_termo/edit/' . $uuid);
    }

        // Halaman audit
    public function audit()
    {
        $this->peneraan_termo_model->set_audit_mode(true);  

        if ($this->input->method() === 'post') {
            return $this->datatable_ssr->run($this->peneraan_termo_model, 'format_audit_datatable_row');
        }

        $data = array('active_nav' => 'peneraan_termo');
        $this->load->view('partials/head', $data);
        $this->load->view('peneraan_termo/audit', $data);
        $this->load->view('partials/footer');
    }

// Dipanggil saat tombol edit di halaman audit diklik pada data yang belum punya salinan
    public function copy_to_audit($uuid)
    {
        $clone = $this->peneraan_termo_model->copy_to_audit($uuid);
        if (!$clone) {
           $this->session->set_flashdata('error_msg', 'Gagal membuat salinan data audit.');
           redirect('peneraan_termo/audit');
       }
       redirect('peneraan_termo/edit/' . $clone->uuid);
   }

    /* =====================================================
     * BAGIAN 4 : HAPUS (SAMPAH) & PULIHKAN
     * ===================================================== */

    public function hapus($uuid)
    {
        if ($this->peneraan_termo_model->delete($uuid)) {
            $this->session->set_flashdata('success_msg', 'Data berhasil dipindah ke sampah');
        } else {
            $this->session->set_flashdata('error_msg', 'Gagal menghapus data');
        }
        redirect('peneraan_termo');
    }

    public function trash()
    {
        // harus dipanggil SEBELUM datatable_ssr->run()
        $this->peneraan_termo_model->set_trash_mode(true);

        if ($this->input->method() === 'post') {
            return $this->datatable_ssr->run($this->peneraan_termo_model, 'format_trash_row');
        }

        $data = array('active_nav' => 'peneraan_termo');
        $this->load->view('partials/head', $data);
        $this->load->view('peneraan_termo/trash', $data);
        $this->load->view('partials/footer');
    }

    public function restore($uuid)
    {
        if ($this->peneraan_termo_model->restore($uuid)) {
            $this->session->set_flashdata('success_msg', 'Data berhasil dipulihkan');
        } else {
            $this->session->set_flashdata('error_msg', 'Gagal memulihkan data');
        }
        redirect('peneraan_termo/trash');
    }

    /* =====================================================
     * BAGIAN 5 : RINGKASAN & HITUNG DATA BELUM
     * ===================================================== */

    public function summary()
    {
        $s = $this->peneraan_termo_model->get_summary($this->input->get('tanggal'));
        $this->output->set_content_type('application/json')->set_output(json_encode($s));
    }

    // Dipakai pop up "Diketahui Semua"
    public function count_belum()
    {
        $tanggal = (string) $this->input->get('tanggal');

        $this->output->set_content_type('application/json')->set_output(json_encode(array(
            'jumlah' => (int) $this->peneraan_termo_model->count_belum($tanggal),
        )));
    }

    /* =====================================================
     * BAGIAN 6 : VERIFIKASI SPV (SATU DATA & MULTI PER TANGGAL)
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

    // Diketahui SPV (satu data)
    public function verifikasi_spv()
    {
        $uuid   = $this->input->post('uuid');
        $status = (int) $this->input->post('status');
        $nama   = $this->session->userdata('nama');

        if ($status !== 1 && $status !== 2) {
            return $this->_json(false, 'Status tidak valid');
        }

        $ok = $this->peneraan_termo_model->update_spv($uuid, $status, $nama);

        return $ok
        ? $this->_json(true, 'Status SPV berhasil disimpan')
        : $this->_json(false, 'Gagal menyimpan verifikasi SPV');
    }

    // Diketahui SPV untuk semua data pada satu tanggal
    public function verifikasi_multi_spv()
    {
        $tanggal = (string) $this->input->post('tanggal');
        $status  = (int) $this->input->post('status');
        $nama    = $this->session->userdata('nama');

        if (empty($tanggal) || ($status !== 1 && $status !== 2)) {
            return $this->_json(false, 'Tanggal atau status tidak valid');
        }

        $jumlah = $this->peneraan_termo_model->update_spv_by_tanggal($tanggal, $status, $nama);

        return $jumlah > 0
        ? $this->_json(true, $jumlah . ' Data berhasil disetujui SPV pada tanggal ' . $tanggal)
        : $this->_json(false, 'Semua data sudah disetujui SPV untuk tanggal ' . $tanggal);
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
            $row = $this->peneraan_termo_model->get_by_uuid($uuid);
            if (!empty($row)) {
                $allData[] = $row;
            }
        }

        if (empty($allData)) {
            $this->session->set_flashdata('error_msg', 'Data yang dipilih tidak ditemukan');
            redirect('peneraan_termo');
        }

        // Langkah 2: urutkan dari yang paling lama
        usort($allData, function ($a, $b) {
            return strtotime($a->created_at) - strtotime($b->created_at);
        });

        // Langkah 3: buka template Excel
        $spreadsheet = IOFactory::load(FCPATH . 'assets/excel/Peneraan Termo.xlsx');
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'PT Charoen Pokphand Indonesia');

        // Langkah 4: isi baris data (mulai baris 10)
        $hari = array(
            'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 'Thursday' => 'Kamis',
            'Friday' => 'Jumat', 'Saturday' => 'Sabtu', 'Sunday' => 'Minggu',
        );
        $tglData = end($allData)->tanggal;
        if (!empty($tglData)) {
            $ts = strtotime($tglData);
            $sheet->setCellValue('B6', 'Hari / Tanggal : ' . $hari[date('l', $ts)] . ', ' . date('d m Y', $ts));
        }

        $row = 10;
        foreach ($allData as $data) {
            $sheet->setCellValue('B' . $row, ($data->kode_termometer_area ?? '') . ' / ' . ($data->area ?? ''));
            $sheet->setCellValue('D' . $row, $data->pukul ?? '');
            $sheet->setCellValue('E' . $row, $data->hasil_tera ?? '');
            $sheet->setCellValue('F' . $row, $data->tindakan_perbaikan ?? '');
            $sheet->setCellValue('G' . $row, $data->nama ?? '');
            // Kolom "Diketahui SPV" hanya terisi jika sudah disetujui
            $sheet->setCellValue('H' . $row, ((int) $data->status_spv === 1) ? ($data->supervisor ?? '') : '');

            $row++;
        }

        // Langkah 5: kirim file ke browser
        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="Peneraan_Termo_Multiple_Report.xlsx"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
    }
}