<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Access_roles extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if ((int) $this->session->userdata('tipe_user') !== 9) {
            show_error('Halaman Access Control hanya dapat diakses Superadmin.', 403);
            exit;
        }
        $this->load->model('Access_role_model');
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
        $this->page('access_control/roles/index', array(
            'title' => 'Daftar Role',
            'roles' => $this->Access_role_model->get_all(),
        ));
    }

    public function create()
    {
        $this->page('access_control/roles/form', array(
            'title'         => 'Tambah Role',
            'role'          => null,
            'allowed_types' => $this->available_types(),
        ));
    }

    public function store()
    {
        $this->form_validation->set_rules('tipe_user', 'Tipe User', 'required|integer');
        $this->form_validation->set_rules('nama_role', 'Nama Role', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'trim|max_length[255]');

        if ($this->form_validation->run() === false) {
            return $this->create();
        }

        $tipe_user = (int) $this->input->post('tipe_user', true);

        if (!in_array($tipe_user, range(0, 20), true)) {
            $this->session->set_flashdata('error', 'Tipe user tidak valid.');
            redirect('access_roles/create');
        }

        if ($this->Access_role_model->get_by_tipe_user($tipe_user)) {
            $this->session->set_flashdata('error', 'Tipe user tersebut sudah terdaftar.');
            redirect('access_roles/create');
        }

        if ($this->Access_role_model->create($this->input->post(NULL, true))) {
            $this->session->set_flashdata('success', 'Role berhasil ditambahkan.');
            redirect('access_roles');
        }

        $this->session->set_flashdata('error', 'Role gagal ditambahkan.');
        redirect('access_roles/create');
    }

    public function edit($id = null)
    {
        $role = $this->Access_role_model->get((int) $id);
        if (!$role) show_404();

        $this->page('access_control/roles/form', array(
            'title'         => 'Edit Role',
            'role'          => $role,
            'allowed_types' => array(),
        ));
    }

    public function update($id = null)
    {
        if (!$this->Access_role_model->get((int) $id)) show_404();

        $this->form_validation->set_rules('nama_role', 'Nama Role', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'trim|max_length[255]');

        if ($this->form_validation->run() === false) {
            return $this->edit($id);
        }

        if ($this->Access_role_model->update($id, $this->input->post(NULL, true))) {
            $this->session->set_flashdata('success', 'Role berhasil diperbarui.');
        } else {
            $this->session->set_flashdata('error', 'Role gagal diperbarui.');
        }
        redirect('access_roles');
    }

    public function permissions($id = null)
    {
        $role = $this->Access_role_model->get((int) $id);
        if (!$role) show_404();

        $this->page('access_control/roles/permissions', array(
            'title'        => 'Atur Permission Role',
            'role'         => $role,
            'permissions'  => $this->Access_permission_model->get_all(),
            'selected_ids' => $this->Access_role_model->get_permission_ids($id),
        ));
    }

    public function save_permissions($id = null)
    {
        if (!$this->Access_role_model->get((int) $id)) show_404();

        $ids = $this->input->post('permission_ids');

        if ($this->Access_role_model->save_permissions($id, is_array($ids) ? $ids : array())) {
            $this->session->set_flashdata('success', 'Permission role berhasil disimpan.');
        } else {
            $this->session->set_flashdata('error', 'Permission role gagal disimpan.');
        }
        redirect('access_roles/permissions/' . (int) $id);
    }

    public function delete($id = null)
    {
        if (strtoupper($this->input->method()) !== 'POST') {
            show_error('Method tidak diizinkan.', 405);
        }
        if (!$this->Access_role_model->get((int) $id)) show_404();

        if ($this->Access_role_model->delete($id)) {
            $this->session->set_flashdata('success', 'Role berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Role tidak bisa dihapus. Pastikan bukan Admin/Superadmin, tidak punya assignment permission, dan tidak dipakai user.');
        }
        redirect('access_roles');
    }

    private function available_types()
    {
        $used = array();
        foreach ($this->Access_role_model->get_all() as $role) {
            $used[] = (int) $role->tipe_user;
        }

        $types = array();
        foreach (range(0, 20) as $value) {
            if (!in_array($value, $used, true)) {
                $types[$value] = $value;
            }
        }
        return $types;
    }
}