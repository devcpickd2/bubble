<?php
date_default_timezone_set('Asia/Jakarta');
use Ramsey\Uuid\Uuid;


class Suhu_ruang_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('login_model');
    }

    public function insert($username)
    {
        // Generate a UUID for the entry
        $uuid = Uuid::uuid4()->toString();

        // Memastikan bahwa semua nilai yang dimasukkan adalah string
        $data = array(
            'uuid' => (string) $uuid,
            'date' => (string) $this->input->post('date'),
            'shift' => (string) $this->input->post('shift'),
            'kondisi' => (string) $this->input->post('kondisi'),
            'problem' => (string) $this->input->post('problem'),
            'tindakan_koreksi' => (string) $this->input->post('tindakan_koreksi'),
            'verifikasi_koreksi' => (string) $this->input->post('verifikasi_koreksi'),
            'produksi' => (string) $this->input->post('produksi'),
            'paraf_produksi' => '✔',
            'supervisor' => (string) $this->input->post('supervisor'),
            'paraf_supervisor' => (string) $this->input->post('paraf_supervisor'),
            'nama' => (string) $username,
        );

        // Insert the data into the database table
        $this->db->insert('suhu_ruang', $data);

        // Return true if rows were affected, meaning the insert was successful
        return ($this->db->affected_rows() > 0) ? true : false;
    }
    public function get_all()
    {

        $this->db->order_by('suhu_ruang.created_at', 'DESC');
        $query = $this->db->get('suhu_ruang');
        return $query->result();
    }

    public function update($uuid, $data)
    {
        // Pastikan setiap nilai dalam data tidak berupa array, jika ada array ubah menjadi string
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                // Jika data adalah array, ubah menjadi string dengan implode
                $data[$key] = implode(',', $value);
            }
        }

        // Update database dengan data yang sudah diproses
        $this->db->where('uuid', $uuid);
        $this->db->update('suhu_ruang', $data);

        // Kembalikan true jika update berhasil, false jika gagal
        return ($this->db->affected_rows() > 0) ? true : false;
    }

    public function get_by_uuid($uuid)
    {
        $this->db->where('uuid', $uuid);
        $query = $this->db->get('suhu_ruang');
        return $query->row();
    }

    public function delete($uuid)
    {
        $this->db->where('uuid', $uuid);
        $this->db->delete('suhu_ruang');
        return ($this->db->affected_rows() > 0) ? true : false;
    }
    public function get_by_date($date)
    {
        $this->db->where('date', $date);
        $query = $this->db->get('suhu_ruang');
        return $query->result();
    }

    public function update_by_date($date, $data)
    {
        // Update all records for the given date
        $this->db->where('date', $date);
        $this->db->update('suhu_ruang', $data);
    }

    public function delete_by_date($date)
    {
        // Delete all records for the given date
        $this->db->where('date', $date);
        $this->db->delete('suhu_ruang');
    }

    public function count_all()
    {
        return $this->db->count_all('suhu_ruang'); // Assuming 'suhu_ruang' is your table name
    }



}