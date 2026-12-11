<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tonase extends CI_Controller {

	public function __construct()
	{
		parent::__construct();

		$this->load->library('form_validation');
		$this->load->model('Tonase_model');
		$this->load->model('login_model');
		if(!$this->login_model->current_user()){
			redirect('login');
		}

		$akses = [
			'tambah' => 'can access tonnage',
			'edit'   => 'can access tonnage',
			'update' => 'can access tonnage',
			'delete' => 'can access tonnage',
		];

		$method = $this->router->fetch_method();
		if (isset($akses[$method]) && !can_access($akses[$method])) {
			show_error('Akses ditolak', 403);
		}
	}

	public function index()
	{
		$data = array( 
			'tonase' => $this->Tonase_model->get_all(),
			'active_nav' => 'tonase', 
		);

		$this->load->view('partials/head', $data);
		$this->load->view('tonase/tonase', $data);
		$this->load->view('partials/footer');
	}

	public function tambah()
	{

		$rules = $this->Tonase_model->rules();
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run() == TRUE) {
			$insert = $this->Tonase_model->insert();
			if ($insert) {
				$this->session->set_flashdata('success_msg', 'Data Tonase Produksi berhasil di simpan');
				redirect('tonase');
			}else {
				$this->session->set_flashdata('error_msg', 'Data Tonase Produksi gagal di simpan');
				redirect('tonase');
			}
		}

		$data = array(
			'active_nav' => 'tonase');

		$this->load->view('partials/head', $data);
		$this->load->view('tonase/tonase-tambah');
		$this->load->view('partials/footer');
	}


	public function edit($uuid)
	{
		$rules = $this->Tonase_model->rules();
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run() == TRUE) {
			
			$update = $this->Tonase_model->update($uuid);
			if ($update) {
				$this->session->set_flashdata('success_msg', 'Data Tonase Produksi berhasil di Update');
				redirect('tonase');
			}else {
				$this->session->set_flashdata('error_msg', 'Data Tonase Produksi gagal di Update');
				redirect('tonase');
			}
		}

		$data = array('tonase' => $this->Tonase_model->get_by_uuid($uuid),
			'active_nav' => 'tonase');
		if (!$data['tonase']) {
			show_404();
		}

		$data['tonase']->revisi = !empty($data['tonase']->revisi)
		? json_decode($data['tonase']->revisi, true)
		: [];

		$this->load->view('partials/head', $data);
		$this->load->view('tonase/tonase-edit', $data);
		$this->load->view('partials/footer');
	}

	public function delete($uuid)
	{
		if (!$uuid) {
			$this->session->set_flashdata('error_msg', 'ID tidak ditemukan.');
			redirect('tonase');
		}

		$deleted = $this->Tonase_model->delete_by_uuid($uuid);

		if ($deleted) {
			$this->session->set_flashdata('success_msg', 'Data Tonase Produksi berhasil dihapus.');
		} else {
			$this->session->set_flashdata('error_msg', 'Gagal Tonase Produksi menghapus data.');
		}

		redirect('tonase');
	}
}
