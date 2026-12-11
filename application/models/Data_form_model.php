<?php 
date_default_timezone_set('Asia/Jakarta');
use Ramsey\Uuid\Uuid;

class Data_form_model extends CI_Model {
	
	public function rules()
	{
		return[
			[
				'field' => 'nama_form',
				'label' => 'Name of Document',
				'rules' => 'required'
			],
			[
				'field' => 'nomor_dokumen',
				'label' => 'Number of Document',
				'rules' => 'required'
			],
			[
				'field' => 'nomor_revisi',
				'label' => 'Number of Revision',
				'rules' => 'required'
			],
			[
				'field' => 'revisi',
				'label' => 'The Revision'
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
		$username 	  = $this->session->userdata('username');
		$nama_form 	  = $this->input->post('nama_form');
		$nomor_dokumen= $this->input->post('nomor_dokumen');
		$nomor_revisi = $this->input->post('nomor_revisi');
		$revisi 	  = $this->input->post('revisi');
		$revisi_json  = json_encode($revisi, JSON_UNESCAPED_UNICODE);
		$keterangan   = $this->input->post('keterangan');

		$data = array(
			'uuid' => $uuid,
			'username' => $username,
			'nama_form' => $nama_form,
			'nomor_dokumen' => $nomor_dokumen,
			'nomor_revisi' => $nomor_revisi,
			'revisi' => $revisi_json,
			'keterangan' => $keterangan
		);

		$this->db->insert('form', $data); 
		return($this->db->affected_rows() > 0) ? true :false;

	}

	public function update($uuid)
	{

		$nama_form 	  = $this->input->post('nama_form');
		$nomor_dokumen= $this->input->post('nomor_dokumen');
		$nomor_revisi = $this->input->post('nomor_revisi');
		$revisi 	  = $this->input->post('revisi');
		$revisi_json  = json_encode($revisi, JSON_UNESCAPED_UNICODE);
		$keterangan   = $this->input->post('keterangan');

		$data = array( 
			'nama_form' => $nama_form,
			'nomor_dokumen' => $nomor_dokumen,
			'nomor_revisi' => $nomor_revisi,
			'revisi' => $revisi_json,
			'keterangan' => $keterangan,
			'modified_at' => date("Y-m-d H:i:s")
		);

		$this->db->update('form', $data, array('uuid' => $uuid));
		return($this->db->affected_rows() > 0) ? true :false;

	}

	public function get_all()
	{
		$this->db->order_by('created_at', 'DESC'); 
		$data = $this->db->get('form')->result();
		return $data;
	}
	
	public function get_by_uuid($uuid)
	{
		$data = $this->db->get_where('form', array('uuid' => $uuid))->row();
		return $data;
	}

	public function delete_by_uuid($uuid)
	{
		$this->db->where('uuid', $uuid);
		return $this->db->delete('form');
	}

	public function get_by_id($id)
	{
		return $this->db->get_where('form', ['id' => $id])->row();
	}
}