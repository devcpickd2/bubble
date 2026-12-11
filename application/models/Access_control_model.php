<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Access_control_model extends CI_Model
{
    public function can_access($tipe_user, $permission_key)
    {
        return $this->db
        ->select('p.id')
        ->from('roles r')
        ->join('role_permissions rp', 'rp.role_id = r.id', 'inner')
        ->join('permissions p', 'p.id = rp.permission_id', 'inner')
        ->where('r.tipe_user', (int) $tipe_user)
        ->where('p.permission_key', $permission_key)
        ->limit(1)
        ->get()
        ->num_rows() > 0;
    }
}