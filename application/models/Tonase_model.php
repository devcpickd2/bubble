<?php 
date_default_timezone_set('Asia/Jakarta');
use Ramsey\Uuid\Uuid;

class Tonase_model extends CI_Model {
	
	public function rules()
	{
		return[
			[
				'field' => 'bulan',
				'label' => 'Month',
				'rules' => 'required'
			],
			[
				'field' => 'jumlah_tonase',
				'label' => 'Amount of Tonnage',
				'rules' => 'required'
			],
			[
				'field' => 'hk',
				'label' => 'HK Production',
				'rules' => 'required'
			],
			[
				'field' => 'keterangan',
				'label' => 'Notes'
			]
		];
	}

	public function insert()
	{
		$uuid = Uuid::uuid4()->toString();

		$username 	   = $this->session->userdata('username');
		$bulan 		   = $this->input->post('bulan') . '-01';
		$jumlah_tonase = $this->input->post('jumlah_tonase');
		$hk 		   = $this->input->post('hk');
		$keterangan    = $this->input->post('keterangan');

		$data = array(
			'uuid' => $uuid,
			'username' => $username,
			'bulan' => $bulan,
			'jumlah_tonase' => $jumlah_tonase,
			'hk' => $hk,
			'keterangan' => $keterangan
		);

		$this->db->insert('tonase', $data); 
		return($this->db->affected_rows() > 0) ? true :false;

	}

	public function update($uuid)
	{

		$bulan 		   = $this->input->post('bulan') . '-01';
		$jumlah_tonase = $this->input->post('jumlah_tonase');
		$hk 		   = $this->input->post('hk');
		$keterangan    = $this->input->post('keterangan');

		$data = array(
			'bulan' => $bulan,
			'jumlah_tonase' => $jumlah_tonase,
			'hk' => $hk,
			'keterangan' => $keterangan,
			'modified_at' => date("Y-m-d H:i:s")
		);

		$this->db->update('tonase', $data, array('uuid' => $uuid));
		return($this->db->affected_rows() > 0) ? true :false;

	}

	public function get_all()
	{
		$this->db->order_by('created_at', 'DESC'); 
		$data = $this->db->get('tonase')->result();
		return $data;
	}
	
	public function get_by_uuid($uuid)
	{
		$data = $this->db->get_where('tonase', array('uuid' => $uuid))->row();
		return $data;
	}

	public function delete_by_uuid($uuid)
	{
		$this->db->where('uuid', $uuid);
		return $this->db->delete('tonase');
	}

	public function get_by_id($id)
	{
		return $this->db->get_where('tonase', ['id' => $id])->row();
	}

	public function get_per_bulan($tahun)
	{
		return $this->db
		->select('MONTH(bulan) AS bulan, SUM(jumlah_tonase) AS total, SUM(hk) AS hk', false)
		->from('tonase')
		->where('YEAR(bulan)', $tahun)
		->group_by('MONTH(bulan)', false)
		->order_by('MONTH(bulan)', 'ASC', false)
		->get()->result_array();
	}
}