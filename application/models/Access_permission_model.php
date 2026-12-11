<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Access_permission_model extends CI_Model
{
    public function get_all()
    {
        return $this->db->order_by('modul', 'ASC')->order_by('nama_permission', 'ASC')->get('permissions')->result();
    }

    public function get($id)
    {
        return $this->db->get_where('permissions', array('id' => (int) $id))->row();
    }

    public function create($data)
    {
        return $this->db->insert('permissions', $this->fields($data));
    }

    public function update($id, $data)
    {
        return $this->db->where('id', (int) $id)->update('permissions', $this->fields($data));
    }

    public function delete($id)
    {
        // role_permissions ikut terhapus lewat FK cascade
        return $this->db->where('id', (int) $id)->delete('permissions');
    }

    public function exists_key($permission_key, $exclude_id = 0)
    {
        $this->db->from('permissions')->where('permission_key', trim($permission_key));
        if ((int) $exclude_id > 0) {
            $this->db->where('id !=', (int) $exclude_id);
        }
        return $this->db->count_all_results() > 0;
    }

    private function fields($data)
    {
        return array(
            'nama_permission' => trim($data['nama_permission']),
            'permission_key'  => trim($data['permission_key']),
            'modul'           => trim($data['modul']),
            'deskripsi'       => isset($data['deskripsi']) ? trim($data['deskripsi']) : null,
        );
    }
}