<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

	public function __construct()
	{
		parent::__construct();

		$this->load->model('login_model');
		$this->load->library('form_validation');

	}

	public function auth() {

		$username = $this->input->post('username');
		$password = $this->input->post('password');

		if($this->login_model->login($username, $password)){
			redirect('home');
		} else {
			$this->session->set_flashdata('error_msg', 'Login Gagal, pastikan username dan password benar!');
			// redirect('login/login');
			$this->load->view('login/login');
		}	
	}

	public function login()
	{
		$this->load->view('login/login');
	}

	public function logout() {

		$this->session->sess_destroy();
		redirect('login');
	}

}
