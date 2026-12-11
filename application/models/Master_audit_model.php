<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Master_audit_model extends CI_Model
{
    private $table = 'master_audit';

    public function get_all($form_type = null, $limit = null, $offset = 0)
    {
        if (!empty($form_type)) {
            $this->db->where('form_type', $form_type);
        }

        $this->db->order_by('form_type', 'ASC');
        $this->db->order_by('field_name', 'ASC');

        if ($limit !== null) {
            $this->db->limit($limit, $offset);
        }

        return $this->db->get($this->table)->result();
    }

    public function count_all($form_type = null, $is_active = null)
    {
        if (!empty($form_type)) {
            $this->db->where('form_type', $form_type);
        }

        if ($is_active !== null) {
            $this->db->where('is_active', $is_active);
        }

        return $this->db->count_all_results($this->table);
    }

    // dipakai form audit untuk membaca standar yang aktif
    public function get_active_by_form($table_name)
    {
        return $this->db
        ->where('form_type', $table_name)
        ->where('is_active', 1)
        ->order_by('field_name', 'ASC')
        ->get($this->table)
        ->result();
    }

    public function get_by_uuid($uuid)
    {
        return $this->db
        ->where('uuid', $uuid)
        ->get($this->table)
        ->row();
    }

    public function insert($data)
    {
        $data['username'] = $this->session->userdata('username');

        return $this->db->insert($this->table, $data);
    }

    public function update_by_uuid($uuid, $data)
    {
        $data['username'] = $this->session->userdata('username');

        return $this->db
        ->where('uuid', $uuid)
        ->update($this->table, $data);
    }

    public function exists_rule($form_type, $field_name, $exclude_uuid = null)
    {
        $this->db
        ->where('form_type', $form_type)
        ->where('field_name', $field_name);

        if ($exclude_uuid !== null) {
            $this->db->where('uuid !=', $exclude_uuid);
        }

        return $this->db->count_all_results($this->table) > 0;
    }

    public function count_by_status($is_active = null)
    {
        if ($is_active !== null) {
            $this->db->where('is_active', $is_active);
        }

        return $this->db->count_all_results($this->table);
    }

    public function _get_post_data()
    {
        $min   = $this->input->post('standard_min');
        $max   = $this->input->post('standard_max');
        $value = $this->input->post('standard_value', true);

        $min   = ($min !== null && trim((string) $min) !== '') ? $min : null;
        $max   = ($max !== null && trim((string) $max) !== '') ? $max : null;
        $value = ($value !== null && trim($value) !== '') ? trim($value) : null;

        return [
            'form_type'      => trim($this->input->post('form_type', true)),
            'field_name'     => trim($this->input->post('field_name', true)),
            'standard_min'   => $min,
            'standard_max'   => $max,
            'standard_value' => $value
        ];
    }

    public function _flash_redirect($type, $message, $module = null)
    {
        $this->session->set_flashdata($type, $message);

        $url = 'master_audit';
        if ($module !== null && $module !== '') {
            $url .= '?module=' . rawurlencode($module);
        }

        redirect($url);
        exit;
    }

    // hasil: ['higiene_karyawan' => ..., 'kebersihan_area' => ...]
    public function parse_kondisi_kerja($raw)
    {
        $raw  = trim((string) $raw);
        $json = json_decode($raw, true);

        if (is_array($json)) {
            return [
                'higiene_karyawan' => trim((string) ($json['higiene_karyawan'] ?? '')),
                'kebersihan_area'  => trim((string) ($json['kebersihan_area'] ?? ''))
            ];
        }

    // format lama: "higiene, kebersihan"
        $p = array_map('trim', explode(',', $raw, 2));

        return [
            'higiene_karyawan' => $p[0] ?? '',
            'kebersihan_area'  => $p[1] ?? ''
        ];
    }
}