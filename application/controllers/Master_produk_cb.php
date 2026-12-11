<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Master_produk_cb extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('login_model');
        $this->load->model('master_produk_cb_model');

        if (!$this->login_model->current_user()) {
            redirect('login');
        }
        // Sama dengan hak akses grup menu Master Data di partials/head.php
        if (!can_access('can access master data')) {
            show_error('Akses ditolak!!!', 403);
        }
    }

    private function _view($view, $data)
    {
        $data['active_nav'] = 'master_produk_cb';
        $this->load->view('partials/head', $data);
        $this->load->view($view, $data);
        $this->load->view('partials/footer');
    }

    public function index()
    {
        $this->_view('master_produk_cb/index', array('produk' => $this->master_produk_cb_model->get_all()));
    }

    // Tanpa $id = tambah, dengan $id = edit
    public function form($id = 0)
    {
        $row = $id ? $this->master_produk_cb_model->get($id) : null;
        if ($id && !$row) {
            show_404();
        }
        $this->_view('master_produk_cb/form', array(
            'row'    => $row,
            'config' => $this->cb_form_schema->config($row ? $row->konfigurasi : ''),
            'params' => $this->cb_form_schema->params(),
            'steps'  => $this->cb_form_schema->steps(),
        ));
    }

    public function simpan()
    {
        if ($this->input->method() !== 'post') {
            redirect('master_produk_cb');
        }
        $id   = (int) $this->input->post('id');
        $nama = trim((string) $this->input->post('nama_produk'));
        $back = 'master_produk_cb/form' . ($id ? '/' . $id : '');

        if ($nama === '' || $this->master_produk_cb_model->name_exists($nama, $id)) {
            $this->session->set_flashdata('error_msg', 'Nama produk wajib diisi dan tidak boleh sama dengan produk lain');
            redirect($back);
        }

        // Koma adalah pemisah data di tabel verifikasi, jadi tidak boleh ada di nama material
        $materials = array();
        foreach ((array) $this->input->post('material') as $m) {
            $namaM = trim(str_replace(array(',', "\r", "\n"), array(';', ' ', ' '), isset($m['nama']) ? $m['nama'] : ''));
            if ($namaM !== '' && count($materials) < Cb_form_schema::MAKS_MATERIAL) {
                $materials[] = array('nama' => $namaM, 'std_kg' => trim(isset($m['std_kg']) ? $m['std_kg'] : ''));
            }
        }

        // Dimensi yang diukur: nama tidak boleh mengandung koma dan harus berhuruf
        $dimensi = array();
        foreach ((array) $this->input->post('dimensi') as $d) {
            $namaD = trim(str_replace(array(',', "\r", "\n"), array(';', ' ', ' '), isset($d['nama']) ? $d['nama'] : ''));
            if (!preg_match('/[A-Za-z]/', $namaD) || count($dimensi) >= Cb_form_schema::MAKS_DIMENSI) {
                continue;
            }
            $baris = array('nama' => $namaD);
            foreach (array('min', 'max') as $batas) {
                $v = str_replace(',', '.', trim(isset($d[$batas]) ? $d[$batas] : ''));
                $baris[$batas] = is_numeric($v) ? $v : '';
            }
            $dimensi[] = $baris;
        }

        $post   = (array) $this->input->post('params');
        $params = array();
        foreach ($this->cb_form_schema->params() as $key => $def) {
            $p     = isset($post[$key]) ? $post[$key] : array();
            $teks  = function ($f) use ($p) { return trim(isset($p[$f]) ? (string) $p[$f] : ''); };
            $angka = function ($f) use ($teks) {
                $v = str_replace(',', '.', $teks($f));
                return is_numeric($v) ? $v : '';
            };
            $params[$key] = array(
                'aktif'       => empty($p['aktif']) ? 0 : 1,
                'label'       => $teks('label') !== '' ? $teks('label') : $def['label'],
                'unit'        => $teks('unit'),
                'placeholder' => $teks('placeholder'),
                'sampel'      => max(1, min($def['slots'], (int) ($teks('sampel') ?: $def['slots']))),
                'min'         => $angka('min'),
                'max'         => $angka('max'),
            );
        }

        $umur   = (int) $this->input->post('umur_simpan_bulan');
        $config = array(
            'jenis_default'     => trim(str_replace(',', ';', (string) $this->input->post('jenis_default'))),
            'jumlah_batch'      => max(1, min(Cb_form_schema::MAKS_BATCH, (int) $this->input->post('jumlah_batch'))),
            'umur_simpan_bulan' => $umur > 0 ? $umur : '',
            'materials'         => $materials,
            'dimensi'           => $dimensi,
            'params'            => $params,
        );

        $ok = $this->master_produk_cb_model->save($id, $nama, $config, $this->session->userdata('nama'));
        $this->session->set_flashdata($ok ? 'success_msg' : 'error_msg', $ok ? 'Master produk berhasil disimpan' : 'Gagal menyimpan master produk');
        redirect($ok ? 'master_produk_cb' : $back);
    }

    public function status($id)
    {
        if ($this->input->method() === 'post') {
            $this->master_produk_cb_model->toggle($id);
        }
        redirect('master_produk_cb');
    }
}
