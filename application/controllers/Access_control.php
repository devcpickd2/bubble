<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Access_control extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if ((int) $this->session->userdata('tipe_user') !== 9) {
            show_error('Halaman Access Control hanya dapat diakses Superadmin.', 403);
            exit;
        }
    }

    public function index()
    {
        redirect('access_roles');
    }
}