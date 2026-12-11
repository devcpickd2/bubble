<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Data_form extends CI_Controller {

	public function __construct()
	{
		parent::__construct();

		$this->load->library('form_validation');
		$this->load->model('Data_form_model');
		$this->load->model('login_model');
		if(!$this->login_model->current_user()){
			redirect('login');
		}
	}

	public function index()
	{
		$data = array( 
			'data_form' => $this->Data_form_model->get_all(),
			'active_nav' => 'data_form', 
		);

		$this->load->view('partials/head', $data);
		$this->load->view('data_form/data_form', $data);
		$this->load->view('partials/footer');
	}

	public function tambah()
	{

		$rules = $this->Data_form_model->rules();
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run() == TRUE) {
			$insert = $this->Data_form_model->insert();
			if ($insert) {
				$this->session->set_flashdata('success_msg', 'Data Form berhasil di simpan');
				redirect('data_form');
			}else {
				$this->session->set_flashdata('error_msg', 'Data Form gagal di simpan');
				redirect('data_form');
			}
		}

		$data = array(
			'active_nav' => 'data_form');

		$this->load->view('partials/head', $data);
		$this->load->view('data_form/data_form-tambah');
		$this->load->view('partials/footer');
	}


	public function edit($uuid)
	{
		$rules = $this->Data_form_model->rules();
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run() == TRUE) {
			
			$update = $this->Data_form_model->update($uuid);
			if ($update) {
				$this->session->set_flashdata('success_msg', 'Data Form berhasil di Update');
				redirect('data_form');
			}else {
				$this->session->set_flashdata('error_msg', 'Data Form gagal di Update');
				redirect('data_form');
			}
		}

		$data = array('data_form' => $this->Data_form_model->get_by_uuid($uuid),
			'active_nav' => 'data_form');
		if (!$data['data_form']) {
			show_404();
		}

		$data['data_form']->revisi = !empty($data['data_form']->revisi)
		? json_decode($data['data_form']->revisi, true)
		: [];

		$this->load->view('partials/head', $data);
		$this->load->view('data_form/data_form-edit', $data);
		$this->load->view('partials/footer');
	}

	public function delete($uuid)
	{
		if (!$uuid) {
			$this->session->set_flashdata('error_msg', 'ID tidak ditemukan.');
			redirect('data_form');
		}

		$deleted = $this->Data_form_model->delete_by_uuid($uuid);

		if ($deleted) {
			$this->session->set_flashdata('success_msg', 'Data Form berhasil dihapus.');
		} else {
			$this->session->set_flashdata('error_msg', 'Gagal Form menghapus data.');
		}

		redirect('data_form');
	}
}
