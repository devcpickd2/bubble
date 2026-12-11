<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Access_permissions extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if ((int) $this->session->userdata('tipe_user') !== 9) {
            show_error('Halaman Access Control hanya dapat diakses Superadmin.', 403);
            exit;
        }
        $this->load->model('Access_permission_model');
        $this->load->library('form_validation');
    }

    private function page($view, $data)
    {
        $data['active_nav'] = 'access_control';
        $this->load->view('partials/head', $data); 
        $this->load->view($view, $data);
        $this->load->view('partials/footer');
    }

    public function index()
    {
        $this->page('access_control/permissions/index', array(
            'title'       => 'Daftar Permission',
            'permissions' => $this->Access_permission_model->get_all(),
        ));
    }

    public function create()
    {
        $this->page('access_control/permissions/form', array(
            'title'      => 'Tambah Permission',
            'permission' => null,
        ));
    }

    public function store()
    {
        $this->set_rules();
        if ($this->form_validation->run() === false) {
            return $this->create();
        }

        $post = $this->input->post(NULL, true);

        if ($this->Access_permission_model->exists_key($post['permission_key'])) {
            $this->session->set_flashdata('error', 'Permission key sudah digunakan.');
            redirect('access_permissions/create');
        }

        if ($this->Access_permission_model->create($post)) {
            $this->session->set_flashdata('success', 'Permission berhasil ditambahkan.');
            redirect('access_permissions');
        }

        $this->session->set_flashdata('error', 'Permission gagal ditambahkan.');
        redirect('access_permissions/create');
    }

    public function edit($id = null)
    {
        $permission = $this->Access_permission_model->get((int) $id);
        if (!$permission) show_404();

        $this->page('access_control/permissions/form', array(
            'title'      => 'Edit Permission',
            'permission' => $permission,
        ));
    }

    public function update($id = null)
    {
        if (!$this->Access_permission_model->get((int) $id)) show_404();

        $this->set_rules();
        if ($this->form_validation->run() === false) {
            return $this->edit($id);
        }

        $post = $this->input->post(NULL, true);

        if ($this->Access_permission_model->exists_key($post['permission_key'], $id)) {
            $this->session->set_flashdata('error', 'Permission key sudah digunakan.');
            redirect('access_permissions/edit/' . (int) $id);
        }

        if ($this->Access_permission_model->update($id, $post)) {
            $this->session->set_flashdata('success', 'Permission berhasil diperbarui.');
        } else {
            $this->session->set_flashdata('error', 'Permission gagal diperbarui.');
        }
        redirect('access_permissions');
    }

    public function delete($id = null)
    {
        if (strtoupper($this->input->method()) !== 'POST') {
            show_error('Method tidak diizinkan.', 405);
        }
        if (!$this->Access_permission_model->get((int) $id)) show_404();

        if ($this->Access_permission_model->delete($id)) {
            $this->session->set_flashdata('success', 'Permission berhasil dihapus beserta assignment-nya.');
        } else {
            $this->session->set_flashdata('error', 'Permission gagal dihapus.');
        }
        redirect('access_permissions');
    }

    private function set_rules()
    {
        $this->form_validation->set_rules('nama_permission', 'Nama Permission', 'required|trim|max_length[150]');
        $this->form_validation->set_rules('permission_key', 'Permission Key', 'required|trim|max_length[150]|regex_match[/^[a-zA-Z0-9 _.-]+$/]');
        $this->form_validation->set_rules('modul', 'Modul', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'trim|max_length[255]');
    }
}