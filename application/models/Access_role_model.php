<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Access_role_model extends CI_Model
{
    public function get_all()
    {
        return $this->db->order_by('tipe_user', 'ASC')->get('roles')->result();
    }

    public function get($id)
    {
        return $this->db->get_where('roles', array('id' => (int) $id))->row();
    }

    public function get_by_tipe_user($tipe_user)
    {
        return $this->db->get_where('roles', array('tipe_user' => (int) $tipe_user))->row();
    }

    public function create($data)
    {
        return $this->db->insert('roles', array(
            'tipe_user' => (int) $data['tipe_user'],
            'nama_role' => trim($data['nama_role']),
            'deskripsi' => isset($data['deskripsi']) ? trim($data['deskripsi']) : null,
        ));
    }

    public function update($id, $data)
    {
        // tipe_user tidak boleh diubah agar tetap cocok dengan akun yang sudah ada
        return $this->db->where('id', (int) $id)->update('roles', array(
            'nama_role' => trim($data['nama_role']),
            'deskripsi' => isset($data['deskripsi']) ? trim($data['deskripsi']) : null,
        ));
    }

    public function delete($id)
    {
        $role = $this->get($id);
        if (!$role || in_array((int) $role->tipe_user, array(0, 9), true)) {
            return false;
        }

        // Role yang masih punya assignment permission tidak boleh dihapus
        if ($this->count_permissions($id) > 0) {
            return false;
        }

        return $this->db->where('id', (int) $id)->delete('roles');
    }

    public function get_permission_ids($role_id)
    {
        $rows = $this->db->select('permission_id')->get_where('role_permissions', array('role_id' => (int) $role_id))->result();
        return array_map('intval', array_column($rows, 'permission_id'));
    }

    public function save_permissions($role_id, $permission_ids)
    {
        $role_id = (int) $role_id;
        $this->db->trans_start();
        $this->db->delete('role_permissions', array('role_id' => $role_id));

        foreach (array_unique(array_map('intval', (array) $permission_ids)) as $pid) {
            if ($pid > 0 && $this->db->where('id', $pid)->count_all_results('permissions') > 0) {
                $this->db->insert('role_permissions', array('role_id' => $role_id, 'permission_id' => $pid));
            }
        }

        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    public function count_permissions($role_id)
    {
        return $this->db->where('role_id', (int) $role_id)->count_all_results('role_permissions');
    }
}