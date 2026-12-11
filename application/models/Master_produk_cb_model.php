<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Master_produk_cb_model extends CI_Model
{
    private $table = 'master_produk_cb';

    public function __construct()
    {
        parent::__construct();
        $this->load->library('cb_form_schema');
    }

    public function get_all()
    {
        return $this->db->order_by('is_active', 'DESC')->order_by('nama_produk', 'ASC')->get($this->table)->result();
    }

    public function get($id)
    {
        return $this->db->where('id', (int) $id)->get($this->table)->row();
    }

    // Daftar produk + konfigurasinya untuk form verifikasi
    public function for_form()
    {
        $list = array();
        foreach ($this->get_all() as $r) {
            $list[] = array(
                'nama'   => $r->nama_produk,
                'aktif'  => (int) $r->is_active,
                'config' => $this->cb_form_schema->config($r->konfigurasi),
            );
        }
        return $list;
    }

    public function name_exists($nama, $kecuali_id = 0)
    {
        return $this->db->where('nama_produk', $nama)->where('id !=', (int) $kecuali_id)
        ->count_all_results($this->table) > 0;
    }

    public function save($id, $nama, array $config, $user)
    {
        $data = array(
            'nama_produk' => $nama,
            'konfigurasi' => json_encode($config, JSON_UNESCAPED_UNICODE),
            'modified_by' => $user,
        );
        return $id
        ? $this->db->where('id', (int) $id)->update($this->table, $data)
        : $this->db->insert($this->table, $data);
    }

    // Produk tidak dihapus, hanya dinonaktifkan, agar data lama tetap terbaca
    public function toggle($id)
    {
        $this->db->set('is_active', '1 - is_active', false)->where('id', (int) $id)->update($this->table);
        return $this->db->affected_rows() > 0;
    }
}
