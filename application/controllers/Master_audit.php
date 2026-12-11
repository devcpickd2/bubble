<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once(APPPATH . '../vendor/autoload.php');
use Ramsey\Uuid\Uuid;

class Master_audit extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library(['session', 'form_validation']);
        $this->load->helper(['url', 'form']);
        $this->load->model(['login_model', 'Master_audit_model', 'Data_form_model']);

        if (!$this->login_model->current_user()) {
            redirect('login');
        }
    }

    public function index()
    {
        $form_type = $this->input->get('module', true);

        $data = [
            'form_list'       => $this->Data_form_model->get_all(),
            'active_nav'      => 'master_audit',
            'master_audit'    => $this->Master_audit_model->get_all($form_type),
            'selected_module' => $form_type,
            'total_aturan'    => $this->Master_audit_model->count_all($form_type),
            'total_aktif'     => $this->Master_audit_model->count_all($form_type, 1),
        ];

        $this->load->view('partials/head', $data);
        $this->load->view('master_audit/master-audit', $data);
        $this->load->view('partials/footer');
    }

    public function tambah()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_404();
        }

        $form_type = trim((string) $this->input->post('form_type', true));

        if (!in_array($form_type, ['pem_sanitasi', 'keb_produksi', 'kondisi_kerja', 'peneraan_termo', 'pem_pengayakan', 'metal'], true)) {
            $this->Master_audit_model->_flash_redirect('error', 'Modul master audit tidak valid.');
        }

        $items = $this->input->post('items');
        if (!is_array($items)) {
            $this->Master_audit_model->_flash_redirect('error', 'Data parameter audit tidak ditemukan.', $form_type);
        }

        $data_simpan = [];

        if ($form_type === 'pem_sanitasi') {
            $parameter_sanitasi = ['sanitasi_0' => 'std_handbasin'];
            $opsi_valid = ['Sesuai', 'Tidak Sesuai'];

            foreach ($parameter_sanitasi as $key => $field_name) {
                if (empty($items[$key]['enabled'])) {
                    continue;
                }

                $value = trim((string) ($items[$key]['standard_value'] ?? ''));

                if (!in_array($value, $opsi_valid, true)) {
                    $this->Master_audit_model->_flash_redirect('error', 'Pilih standar Handbasin: Sesuai atau Tidak Sesuai.', $form_type);
                }

                $data_simpan[] = [
                    'form_type'      => $form_type,
                    'field_name'     => $field_name,
                    'standard_min'   => null,
                    'standard_max'   => null,
                    'standard_value' => $value
                ];
            }
        } elseif ($form_type === 'keb_produksi') {
            $item = $items['keb_produksi_0'] ?? [];

            if (empty($item['enabled'])) {
                $this->Master_audit_model->_flash_redirect('error', 'Aktifkan parameter Kondisi Kebersihan Ruang terlebih dahulu.', $form_type);
            }

            $field_name = trim((string) ($item['field_name'] ?? ''));
            $value      = trim((string) ($item['standard_value'] ?? ''));

            if ($field_name !== 'kondisi' || !in_array($value, ['0', '1', '2', '3', '4', '5', '6'], true)) {
                $this->Master_audit_model->_flash_redirect('error', 'Standar kondisi kebersihan ruang tidak valid.', $form_type);
            }

            $data_simpan[] = [
                'form_type'      => $form_type,
                'field_name'     => 'kondisi',
                'standard_min'   => null,
                'standard_max'   => null,
                'standard_value' => $value
            ];
        } elseif ($form_type === 'kondisi_kerja') {
            $fields = ['kondisi', 'problem', 'tindakan_koreksi', 'verifikasi_koreksi'];

            foreach ($fields as $i => $field_name) {
                $item = $items['kondisi_kerja_' . $i] ?? [];

                if (empty($item['enabled'])) {
                    continue;
                }

                $value = trim((string) ($item['standard_value'] ?? ''));

                if (!in_array($value, ['Ok', 'Tidak Ok'], true)) {
                    $this->Master_audit_model->_flash_redirect('error', 'Pilih standar ' . $field_name . ': Ok atau Tidak Ok.', $form_type);
                }

                $data_simpan[] = [
                    'form_type'      => $form_type,
                    'field_name'     => $field_name,
                    'standard_min'   => null,
                    'standard_max'   => null,
                    'standard_value' => $value
                ];
            }
        } elseif ($form_type === 'peneraan_termo') {
            $item = $items['peneraan_termo_0'] ?? [];

            if (empty($item['enabled'])) {
                $this->Master_audit_model->_flash_redirect('error', 'Aktifkan parameter Hasil Tera terlebih dahulu.', $form_type);
            }

            $value = str_replace(',', '.', trim((string) ($item['standard_value'] ?? '')));

            if (!preg_match('/^-?\d+(\.\d)?$/', $value)) {
                $this->Master_audit_model->_flash_redirect('error', 'Standar Hasil Tera harus angka dengan 1 angka di belakang koma.', $form_type);
            }

            $data_simpan[] = [
                'form_type'      => $form_type,
                'field_name'     => 'hasil_tera',
                'standard_min'   => null,
                'standard_max'   => null,
                'standard_value' => number_format((float) $value, 1, '.', '')
            ];
        } elseif ($form_type === 'pem_pengayakan') {
            $fields = ['screen_mess', 'kerikil', 'benang', 'kondisi_screen_ayakan'];

            foreach ($fields as $i => $field_name) {
                $item = $items['pem_pengayakan_' . $i] ?? [];

                if (empty($item['enabled'])) {
                    continue;
                }

                $value = trim((string) ($item['standard_value'] ?? ''));

                if (!$this->_valid_pengayakan($field_name, $value)) {
                    $this->Master_audit_model->_flash_redirect('error', 'Standar ' . $field_name . ' tidak valid.', $form_type);
                }

                $data_simpan[] = [
                    'form_type'      => $form_type,
                    'field_name'     => $field_name,
                    'standard_min'   => null,
                    'standard_max'   => null,
                    'standard_value' => $value
                ];
            }
        } elseif ($form_type === 'metal') {
            $fields = ['fe_d', 'fe_t', 'fe_b', 'nonfe_d', 'nonfe_t', 'nonfe_b', 'sus_d', 'sus_t', 'sus_b'];

            foreach ($fields as $i => $field_name) {
                $item = $items['metal_' . $i] ?? [];

                if (empty($item['enabled'])) {
                    continue;
                }

                $value = trim((string) ($item['standard_value'] ?? ''));

                if (!in_array($value, ['terdeteksi', 'tidak terdeteksi'], true)) {
                    $this->Master_audit_model->_flash_redirect('error', 'Pilih standar ' . $field_name . '.', $form_type);
                }

                $data_simpan[] = [
                    'form_type'      => $form_type,
                    'field_name'     => $field_name,
                    'standard_min'   => null,
                    'standard_max'   => null,
                    'standard_value' => $value
                ];
            }
        }

        if (empty($data_simpan)) {
            $pesan_modul = [
                'pem_sanitasi' => 'Aktifkan minimal satu parameter Sanitasi.',
                'keb_produksi' => 'Aktifkan parameter kondisi kebersihan ruang.',
                'kondisi_kerja' => 'Aktifkan minimal satu parameter Kondisi Kerja.',
                'peneraan_termo' => 'Aktifkan parameter Hasil Tera.',
                'pem_pengayakan' => 'Aktifkan minimal satu parameter Pemeriksaan Pengayakan.',
                'metal' => 'Aktifkan minimal satu parameter Pemeriksaan Metal.',
            ];
            $pesan = $pesan_modul[$form_type] ?? 'Aktifkan minimal satu parameter.';
            $this->Master_audit_model->_flash_redirect('error', $pesan, $form_type);
        }

        foreach ($data_simpan as $data) {
            if ($this->Master_audit_model->exists_rule($data['form_type'], $data['field_name'])) {
                $this->Master_audit_model->_flash_redirect('error', 'Aturan untuk parameter ' . $data['field_name'] . ' sudah tersedia.', $form_type);
            }
        }

        $this->db->trans_begin();

        foreach ($data_simpan as $data) {
            $data['uuid']      = Uuid::uuid4()->toString();
            $data['is_active'] = 1;

            if (!$this->Master_audit_model->insert($data)) {
                $this->db->trans_rollback();
                $this->Master_audit_model->_flash_redirect('error', 'Master audit gagal disimpan. Tidak ada aturan yang disimpan.', $form_type);
            }
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            $this->Master_audit_model->_flash_redirect('error', 'Terjadi kesalahan database saat menyimpan master audit.', $form_type);
        }

        $this->db->trans_commit();
        $this->Master_audit_model->_flash_redirect('success', 'Master audit berhasil ditambahkan.', $form_type);
    }

    // edit sanitasi
    public function edit_sanitasi()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_404();
        }

        $modul = 'pem_sanitasi';
        $items = $this->input->post('items');

        if (!is_array($items) || !isset($items['sanitasi_0']) || !is_array($items['sanitasi_0'])) {
            $this->Master_audit_model->_flash_redirect('error', 'Data konfigurasi Sanitasi tidak valid.', $modul);
        }

        $item  = $items['sanitasi_0'];
        $field = 'std_handbasin';

        if (isset($item['field_name']) && $item['field_name'] !== $field) {
            $this->Master_audit_model->_flash_redirect('error', 'Parameter Sanitasi tidak valid.', $modul);
        }

        $existing = $this->db
        ->where('form_type', $modul)
        ->where('field_name', $field)
        ->get('master_audit')
        ->row();

        $enabled = !empty($item['enabled']);

        $this->db->trans_begin();

        if (!$enabled) {
            if ($existing) {
                $this->Master_audit_model->update_by_uuid($existing->uuid, ['is_active' => 0]);
            }
        } else {
            $value = trim((string) ($item['standard_value'] ?? ''));

            if (!in_array($value, ['Sesuai', 'Tidak Sesuai'], true)) {
                $this->db->trans_rollback();
                $this->Master_audit_model->_flash_redirect('error', 'Pilih standar Handbasin: Sesuai atau Tidak Sesuai.', $modul);
            }

            $data = [
                'standard_min'   => null,
                'standard_max'   => null,
                'standard_value' => $value,
                'is_active'      => 1
            ];

            if ($existing) {
                $this->Master_audit_model->update_by_uuid($existing->uuid, $data);
            } else {
                $this->Master_audit_model->insert(array_merge($data, [
                    'uuid'       => Uuid::uuid4()->toString(),
                    'form_type'  => $modul,
                    'field_name' => $field
                ]));
            }
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            $this->Master_audit_model->_flash_redirect('error', 'Konfigurasi Sanitasi gagal diperbarui.', $modul);
        }

        $this->db->trans_commit();
        $this->Master_audit_model->_flash_redirect('success', 'Konfigurasi Sanitasi berhasil diperbarui.', $modul);
    }

    // edit kebersihan ruang produksi
    public function edit_kebproduksi()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_404();
        }

        $modul = 'keb_produksi';
        $uuid  = trim((string) $this->input->post('uuid'));
        $field = trim((string) $this->input->post('field_name'));
        $aktif = $this->input->post('enabled') === '1';
        $nilai = trim((string) $this->input->post('standard_value'));

        $opsi_valid = ['0', '1', '2', '3', '4', '5', '6'];

        if ($uuid === '' || $field !== 'kondisi') {
            $this->Master_audit_model->_flash_redirect('error', 'Data aturan Kebersihan Ruang tidak valid.', $modul);
        }

        $existing = $this->db
        ->where('uuid', $uuid)
        ->where('form_type', $modul)
        ->where('field_name', 'kondisi')
        ->get('master_audit')
        ->row();

        if (!$existing) {
            $this->Master_audit_model->_flash_redirect('error', 'Aturan Kebersihan Ruang tidak ditemukan.', $modul);
        }

        $data = ['is_active' => $aktif ? 1 : 0];

        if ($aktif) {
            if (!in_array($nilai, $opsi_valid, true)) {
                $this->Master_audit_model->_flash_redirect('error', 'Pilih standar Kebersihan Ruang yang valid.', $modul);
            }

            $data['standard_value'] = $nilai;
            $data['standard_min']   = null;
            $data['standard_max']   = null;
        }

        $ok = $this->Master_audit_model->update_by_uuid($uuid, $data);

        $this->Master_audit_model->_flash_redirect(
            $ok ? 'success' : 'error',
            $ok ? 'Aturan Kebersihan Ruang berhasil diperbarui.' : 'Aturan Kebersihan Ruang gagal diperbarui.',
            $modul
        );
    }

    // edit kondisi kerja
    public function edit_kondisikerja()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_404();
        }

        $modul  = 'kondisi_kerja';
        $fields = ['kondisi', 'problem', 'tindakan_koreksi', 'verifikasi_koreksi'];
        $uuid   = trim((string) $this->input->post('uuid'));
        $field  = trim((string) $this->input->post('field_name'));
        $aktif  = $this->input->post('enabled') === '1';
        $nilai  = trim((string) $this->input->post('standard_value'));

        if ($uuid === '' || !in_array($field, $fields, true)) {
            $this->Master_audit_model->_flash_redirect('error', 'Data aturan Kondisi Kerja tidak valid.', $modul);
        }

        $existing = $this->db
        ->where('uuid', $uuid)
        ->where('form_type', $modul)
        ->where('field_name', $field)
        ->get('master_audit')
        ->row();

        if (!$existing) {
            $this->Master_audit_model->_flash_redirect('error', 'Aturan Kondisi Kerja tidak ditemukan.', $modul);
        }

        $data = ['is_active' => $aktif ? 1 : 0];

        if ($aktif) {
            if (!in_array($nilai, ['Ok', 'Tidak Ok'], true)) {
                $this->Master_audit_model->_flash_redirect('error', 'Pilih standar Ok atau Tidak Ok.', $modul);
            }

            $data['standard_value'] = $nilai;
            $data['standard_min']   = null;
            $data['standard_max']   = null;
        }

        $ok = $this->Master_audit_model->update_by_uuid($uuid, $data);

        $this->Master_audit_model->_flash_redirect(
            $ok ? 'success' : 'error',
            $ok ? 'Aturan Kondisi Kerja berhasil diperbarui.' : 'Aturan Kondisi Kerja gagal diperbarui.',
            $modul
        );
    }

// edit peneraan termo
    public function edit_peneraantermo()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_404();
        }

        $modul = 'peneraan_termo';
        $uuid  = trim((string) $this->input->post('uuid'));
        $field = trim((string) $this->input->post('field_name'));
        $aktif = $this->input->post('enabled') === '1';
        $nilai = str_replace(',', '.', trim((string) $this->input->post('standard_value')));

        if ($uuid === '' || $field !== 'hasil_tera') {
            $this->Master_audit_model->_flash_redirect('error', 'Data aturan Peneraan Termo tidak valid.', $modul);
        }

        $existing = $this->db
        ->where('uuid', $uuid)
        ->where('form_type', $modul)
        ->where('field_name', 'hasil_tera')
        ->get('master_audit')
        ->row();

        if (!$existing) {
            $this->Master_audit_model->_flash_redirect('error', 'Aturan Peneraan Termo tidak ditemukan.', $modul);
        }

        $data = ['is_active' => $aktif ? 1 : 0];

        if ($aktif) {
            if (!preg_match('/^-?\d+(\.\d)?$/', $nilai)) {
                $this->Master_audit_model->_flash_redirect('error', 'Standar Hasil Tera harus angka dengan 1 angka di belakang koma.', $modul);
            }

            $data['standard_value'] = number_format((float) $nilai, 1, '.', '');
            $data['standard_min']   = null;
            $data['standard_max']   = null;
        }

        $ok = $this->Master_audit_model->update_by_uuid($uuid, $data);

        $this->Master_audit_model->_flash_redirect(
            $ok ? 'success' : 'error',
            $ok ? 'Aturan Peneraan Termo berhasil diperbarui.' : 'Aturan Peneraan Termo gagal diperbarui.',
            $modul
        );
    }

    private function _valid_pengayakan($field, $value)
    {
        if ($field === 'kondisi_screen_ayakan') {
            return in_array($value, ['Oke', 'Tidak Oke'], true);
        }
        return in_array($field, ['screen_mess', 'kerikil', 'benang'], true) && preg_match('/^\d+$/', $value) === 1;
    }

// edit pemeriksaan pengayakan
    public function edit_pengayakan()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_404();
        }

        $modul = 'pem_pengayakan';
        $uuid  = trim((string) $this->input->post('uuid'));
        $field = trim((string) $this->input->post('field_name'));
        $aktif = $this->input->post('enabled') === '1';
        $nilai = trim((string) $this->input->post('standard_value'));

        $existing = $this->db
        ->where('uuid', $uuid)
        ->where('form_type', $modul)
        ->where('field_name', $field)
        ->get('master_audit')
        ->row();

        if ($uuid === '' || !$existing) {
            $this->Master_audit_model->_flash_redirect('error', 'Aturan Pengayakan tidak ditemukan.', $modul);
        }

        $data = ['is_active' => $aktif ? 1 : 0];

        if ($aktif) {
            if (!$this->_valid_pengayakan($field, $nilai)) {
                $this->Master_audit_model->_flash_redirect('error', 'Standar ' . $field . ' tidak valid.', $modul);
            }

            $data['standard_value'] = $nilai;
            $data['standard_min']   = null;
            $data['standard_max']   = null;
        }

        $ok = $this->Master_audit_model->update_by_uuid($uuid, $data);

        $this->Master_audit_model->_flash_redirect(
            $ok ? 'success' : 'error',
            $ok ? 'Aturan Pengayakan berhasil diperbarui.' : 'Aturan Pengayakan gagal diperbarui.',
            $modul
        );
    }

    // edit metal detector
    public function edit_metal()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_404();
        }

        $modul  = 'metal';
        $fields = ['fe_d', 'fe_t', 'fe_b', 'nonfe_d', 'nonfe_t', 'nonfe_b', 'sus_d', 'sus_t', 'sus_b'];
        $uuid   = trim((string) $this->input->post('uuid'));
        $field  = trim((string) $this->input->post('field_name'));
        $aktif  = $this->input->post('enabled') === '1';
        $nilai  = trim((string) $this->input->post('standard_value'));

        if ($uuid === '' || !in_array($field, $fields, true)) {
            $this->Master_audit_model->_flash_redirect('error', 'Data aturan Metal Detector tidak valid.', $modul);
        }

        $existing = $this->db
        ->where('uuid', $uuid)
        ->where('form_type', $modul)
        ->where('field_name', $field)
        ->get('master_audit')
        ->row();

        if (!$existing) {
            $this->Master_audit_model->_flash_redirect('error', 'Aturan Metal Detector tidak ditemukan.', $modul);
        }

        $data = ['is_active' => $aktif ? 1 : 0];

        if ($aktif) {
            if (!in_array($nilai, ['terdeteksi', 'tidak terdeteksi'], true)) {
                $this->Master_audit_model->_flash_redirect('error', 'Pilih standar Terdeteksi atau Tidak Terdeteksi.', $modul);
            }

            $data['standard_value'] = $nilai;
            $data['standard_min']   = null;
            $data['standard_max']   = null;
        }

        $ok = $this->Master_audit_model->update_by_uuid($uuid, $data);

        $this->Master_audit_model->_flash_redirect(
            $ok ? 'success' : 'error',
            $ok ? 'Aturan Metal Detector berhasil diperbarui.' : 'Aturan Metal Detector gagal diperbarui.',
            $modul
        );
    }

    // edit umum (modul yang belum punya modal sendiri)
    public function edit($uuid)
    {
        $master = $this->Master_audit_model->get_by_uuid($uuid);

        if (!$master) {
            show_404();
        }

        if ($this->input->method(TRUE) !== 'POST') {
            $data = [
                'active_nav' => 'master_audit',
                'master'     => $master
            ];

            $this->load->view('partials/head', $data);
            $this->load->view('master_audit/master-audit-edit', $data);
            $this->load->view('partials/footer');
            return;
        }

        $this->_set_rules();

        if (!$this->form_validation->run()) {
            $this->Master_audit_model->_flash_redirect('error', strip_tags(validation_errors()), $master->form_type);
        }

        $data = $this->Master_audit_model->_get_post_data();

        if ($this->Master_audit_model->exists_rule($data['form_type'], $data['field_name'], $uuid)) {
            $this->Master_audit_model->_flash_redirect('error', 'Aturan untuk modul dan kolom tersebut sudah tersedia.', $master->form_type);
        }

        $ok = $this->Master_audit_model->update_by_uuid($uuid, $data);

        $this->Master_audit_model->_flash_redirect(
            $ok ? 'success' : 'error',
            $ok ? 'Master audit berhasil diperbarui.' : 'Master audit gagal diperbarui.',
            $master->form_type
        );
    }

    public function nonaktifkan($uuid)
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_404();
        }

        $master = $this->Master_audit_model->get_by_uuid($uuid);

        if (!$master) {
            show_404();
        }

        if ((int) $master->is_active === 0) {
            $this->Master_audit_model->_flash_redirect('error', 'Aturan sudah nonaktif.', $master->form_type);
        }

        $ok = $this->Master_audit_model->update_by_uuid($uuid, ['is_active' => 0]);

        $this->Master_audit_model->_flash_redirect(
            $ok ? 'success' : 'error',
            $ok ? 'Master audit berhasil dinonaktifkan.' : 'Master audit gagal dinonaktifkan.',
            $master->form_type
        );
    }

    public function hapus($uuid)
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_404();
        }

        $item = $this->Master_audit_model->get_by_uuid($uuid);

        if (!$item) {
            show_404();
        }

        $this->db->where('uuid', $uuid);
        $deleted = $this->db->delete('master_audit');

        $this->Master_audit_model->_flash_redirect(
            $deleted ? 'success' : 'error',
            $deleted ? 'Aturan audit berhasil dihapus.' : 'Aturan audit gagal dihapus.',
            $item->form_type
        );
    }

    private function _set_rules()
    {
        $this->form_validation->set_rules('form_type', 'Modul QC', 'required|trim|max_length[255]');
        $this->form_validation->set_rules('field_name', 'Nama Kolom', 'required|trim|max_length[255]');
        $this->form_validation->set_rules('standard_min', 'Standar Minimum', 'trim|numeric');
        $this->form_validation->set_rules('standard_max', 'Standar Maksimum', 'trim|numeric');
        $this->form_validation->set_rules('standard_value', 'Nilai Standar', 'trim|max_length[255]');
    }
}