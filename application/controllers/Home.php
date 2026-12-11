<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Home extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('login_model');
		$this->load->model('dashboard_model');
		$this->load->model('Suhu_bc_model');

		if (!$this->login_model->current_user()) { 
			redirect('login');
		}
	}

	public function index()
	{
		date_default_timezone_set('Asia/Jakarta');

		$today = date('Y-m-d');
		$start = $this->input->get('start') ?: $today;
		$end   = $this->input->get('end')   ?: $today;
		if ($start > $end) {
			$end = $start;
		}

    // batas query: awal bulan dari $start sampai akhir bulan dari $end
		$qStart = date('Y-01-01', strtotime($start)); 
		$qEnd   = date('Y-12-31', strtotime($end));     

		$grafana_base = 'http://10.26.9.33:3000/d-solo/adl6r4f/bubble?orgId=1&timezone=browser&panelId=1&theme=light&refresh=30s';
		$suhu_days = [];
		for ($t = strtotime($start); $t <= strtotime($end); $t = strtotime('+1 day', $t)) {
			$ymd  = date('Y-m-d', $t);
			$from = (strtotime($ymd . ' 00:00:00') - 1800) * 1000;
			$to   = (strtotime($ymd . ' 23:59:59') + 1800) * 1000;
			$suhu_days[] = [
				'judul' => date('d-m-Y', $t),
				'url'   => $grafana_base . "&from={$from}&to={$to}",
			];
		}

		$data = [
			'start'         => $start,
			'end'           => $end,
			'tonase'        => $this->dashboard_model->tonase($qStart, $qEnd),
			'ket_harian'    => $this->dashboard_model->ketidaksesuaian_harian($qStart, $qEnd),
			'kontam_harian' => $this->dashboard_model->kontaminasi_harian($qStart, $qEnd),
			'stat_harian'   => $this->dashboard_model->stat_harian($qStart, $qEnd),
			'suhu_slides'   => $this->Suhu_bc_model->get_bubble_slides($start, $end),
			'suhu_pusat'    => $this->dashboard_model->suhu_pusat_harian($start, $end),
			'ket_detail'    => $this->dashboard_model->ketidaksesuaian_detail($qStart, $qEnd),
			'kontam_detail' => $this->dashboard_model->kontaminasi_detail($qStart, $qEnd),
			'suhu_days' 	=> $suhu_days,
		];

		$this->load->view('partials/head');
		$this->load->view('home/home', $data);
		$this->load->view('partials/footer');
	}
}