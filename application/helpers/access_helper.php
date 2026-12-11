<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('can_access')) {
    function can_access($permission_key)
    {
        $CI =& get_instance();
        $tipe_user = $CI->session->userdata('tipe_user');

        if ($tipe_user === null) {
            return false;
        }

        // Superadmin (9) akses penuh
        if ((int) $tipe_user === 9) {
            return true;
        }

        $CI->load->model('Access_control_model');
        return $CI->Access_control_model->can_access((int) $tipe_user, $permission_key);
    }
}